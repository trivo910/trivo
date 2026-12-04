<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use DOMDocument;
use DOMXPath;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use App\Services\Content\LighthouseReport;
use App\Services\Content\PageSpeedReports;
use App\Services\Leads\RecordSeoAuditLead;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class SeoAuditController extends Controller
{
    public function generate(Request $request)
    {
        set_time_limit(180);
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048', 'url:http,https'],
            'name' => ['required', 'string', 'max:150', 'not_regex:/[\r\n]/'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['required', 'string', 'max:50', 'regex:/^[0-9+().\s-]+$/D'],
            'website' => ['nullable', 'string', 'max:0'],
        ]);
        $url = $data['url'];
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $scheme = strtolower($parts['scheme'] ?? '');
        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);
        if (! in_array($scheme, ['http', 'https'], true) || ! in_array($port, [80, 443], true)
            || isset($parts['user']) || isset($parts['pass']) || filter_var($host, FILTER_VALIDATE_IP)
            || ! preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/D', $host)) {
            throw ValidationException::withMessages(['url' => 'Enter a public website URL using HTTP or HTTPS.']);
        }
        $records = dns_get_record($host, DNS_A | DNS_AAAA) ?: [];
        $addresses = array_values(array_unique(array_filter(array_map(fn ($record) => $record['ip'] ?? $record['ipv6'] ?? null, $records))));
        if (! $addresses || collect($addresses)->contains(fn ($ip) => ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE))) {
            throw ValidationException::withMessages(['url' => 'The website must resolve only to public IP addresses.']);
        }
        $ip = $addresses[0];
        $origin = $scheme.'://'.$host.(isset($parts['port']) ? ':'.$port : '');
        try {
            $html = $this->fetch($url, $host, $port, $ip);
            if ($html === null) {
                throw ValidationException::withMessages(['url' => 'Could not fetch that page. Check the URL and try again.']);
            }
            $robots = $this->fetch($origin.'/robots.txt', $host, $port, $ip);
            $sitemap = $this->fetch($origin.'/sitemap.xml', $host, $port, $ip);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw ValidationException::withMessages(['url' => 'Could not fetch that page. Check the URL and try again.']);
        }
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML($html ?: '<html></html>', LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xpath = new DOMXPath($dom);
        $title = mb_substr(trim($xpath->evaluate('string(//title[1])')), 0, 1000);
        $description = mb_substr(trim($xpath->evaluate('string(//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"][1]/@content)')), 0, 1000);
        $canonical = mb_substr(trim($xpath->evaluate('string(//link[contains(concat(" ", translate(normalize-space(@rel),"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"), " "), " canonical ")][1]/@href)')), 0, 2048);
        $h1 = $dom->getElementsByTagName('h1')->length;
        $images = $dom->getElementsByTagName('img');
        $withAlt = 0;
        foreach ($images as $image) { if ($image->hasAttribute('alt')) { $withAlt++; } }
        $checks = [];
        $add = function ($label, $status, $detail, $points) use (&$checks) { $checks[] = compact('label', 'status', 'detail', 'points'); };
        $add('HTTPS', $scheme === 'https' ? 'Pass' : 'Fail', 'Submitted URL uses '.strtoupper($scheme).'.', $scheme === 'https' ? 10 : 0);
        foreach ([['Title tag', $title, 30, 65], ['Meta description', $description, 100, 165]] as [$label, $value, $min, $max]) {
            $length = mb_strlen($value); $good = $length >= $min && $length <= $max;
            $add($label, $good ? 'Pass' : ($length ? 'Warning' : 'Fail'), $length ? $value.' ('.$length.' characters)' : 'Not found.', $good ? 15 : ($length ? 8 : 0));
        }
        $add('H1 heading', $h1 === 1 ? 'Pass' : ($h1 ? 'Warning' : 'Fail'), "Found $h1 H1 heading(s).", $h1 === 1 ? 15 : ($h1 ? 7 : 0));
        $add('Canonical', $canonical ? 'Pass' : 'Warning', $canonical ?: 'Not found.', $canonical ? 10 : 0);
        $add('Image alt attributes', $withAlt === $images->length ? 'Pass' : 'Warning', "$withAlt of {$images->length} images have an alt attribute.", $images->length ? (int) round(10 * $withAlt / $images->length) : 10);
        $viewport = $xpath->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="viewport"]')->length > 0;
        $add('Viewport', $viewport ? 'Pass' : 'Fail', $viewport ? 'Present.' : 'Not found.', $viewport ? 10 : 0);
        $add('robots.txt', $robots !== null ? 'Pass' : 'Warning', $robots !== null ? 'Accessible.' : 'Not accessible at the root.', $robots !== null ? 5 : 0);
        $hasSitemap = $sitemap !== null && (bool) preg_match('/<(?:\w+:)?(?:urlset|sitemapindex)\b/i', $sitemap);
        $add('XML sitemap', $hasSitemap ? 'Pass' : 'Warning', $hasSitemap ? 'Detected at the root.' : 'Not detected at /sitemap.xml.', $hasSitemap ? 5 : 0);
        $schema = $xpath->query('//script[translate(@type,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="application/ld+json"]')->length > 0;
        $add('Structured data', $schema ? 'Pass' : 'Warning', $schema ? 'JSON-LD detected.' : 'No JSON-LD detected.', $schema ? 5 : 0);
        $headingCounts = [];
        for ($level = 1; $level <= 6; $level++) $headingCounts['H'.$level] = $dom->getElementsByTagName('h'.$level)->length;
        $linkResults = $this->checkLinks($xpath, $url, $host, $scheme, $port, $ip);
        $missingAlt = [];
        foreach ($images as $image) {
            if (! $image->hasAttribute('alt') && count($missingAlt) < 20) $missingAlt[] = mb_substr($image->getAttribute('src') ?: '(source not specified)', 0, 300);
        }
        $meta = [];
        foreach ($xpath->query('//meta[@name or @property]') as $node) {
            $name = strtolower($node->getAttribute('name') ?: $node->getAttribute('property'));
            if (in_array($name, ['robots', 'googlebot', 'og:title', 'og:description', 'og:image', 'twitter:card', 'twitter:title', 'twitter:description', 'twitter:image'], true)) {
                $meta[$name] = mb_substr($node->getAttribute('content'), 0, 500);
            }
        }
        $details = ['title' => $title, 'description' => $description, 'canonical' => $canonical, 'language' => $dom->documentElement?->getAttribute('lang') ?: '', 'headingCounts' => $headingCounts, 'linkResults' => $linkResults, 'missingAlt' => $missingAlt, 'imageCount' => $images->length, 'meta' => $meta, 'screenshot' => null, 'desktopScreenshot' => null, 'lighthouse' => ['mobile' => app(LighthouseReport::class)->parse([]), 'desktop' => app(LighthouseReport::class)->parse([])], 'opportunities' => []];
        $reports = app(PageSpeedReports::class)->fetch($url);
        foreach (['mobile', 'desktop'] as $device) {
            $details['lighthouse'][$device] = $reports[$device]['report'];
            $screenshot = data_get($reports[$device]['raw'], 'audits.final-screenshot.details.data');
            if (is_string($screenshot) && strlen($screenshot) < 1500000 && preg_match('~^data:image/(?:jpeg|png|webp);base64,[A-Za-z0-9+/=]+$~D', $screenshot)) $details[$device === 'mobile' ? 'screenshot' : 'desktopScreenshot'] = $screenshot;
        }
        $scores = ['seo' => $details['lighthouse']['mobile']['categories']['SEO'], 'performance' => $details['lighthouse']['mobile']['categories']['Performance']];
        foreach (data_get($reports['mobile']['raw'], 'audits', []) as $audit) {
            if (count($details['opportunities']) >= 8) break;
            if (($audit['details']['type'] ?? '') !== 'opportunity' || ! is_numeric($audit['details']['overallSavingsMs'] ?? null) || $audit['details']['overallSavingsMs'] < 100) continue;
            $details['opportunities'][] = ['title' => mb_substr((string) ($audit['title'] ?? 'Opportunity'), 0, 180), 'value' => mb_substr((string) ($audit['displayValue'] ?? ''), 0, 120)];
        }
        $pdf = Pdf::loadView('seo.pdf', ['url' => $url, 'domain' => $host, 'checks' => $checks, 'score' => array_sum(array_column($checks, 'points')), 'scores' => $scores, 'details' => $details, 'date' => now()->format('d M Y, H:i')])->setPaper('a4');
        $response = $pdf->download('seo-audit-'.$host.'.pdf');
        app(RecordSeoAuditLead::class)->handle($data, $url, (string) $request->ip());

        return $response;
    }

    private function fetch(string $url, string $host, int $port, string $ip): ?string
    {
        $body = '';
        $curl = curl_init($url);
        curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => false, CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 12, CURLOPT_PROXY => '', CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS, CURLOPT_RESOLVE => [$host.':'.$port.':'.(str_contains($ip, ':') ? '['.$ip.']' : $ip)], CURLOPT_USERAGENT => 'Trivo SEO Audit/1.0', CURLOPT_WRITEFUNCTION => function ($curl, $chunk) use (&$body) { if (strlen($body) + strlen($chunk) > 2097152) return 0; $body .= $chunk; return strlen($chunk); }]);
        $ok = curl_exec($curl); $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE); curl_close($curl);
        return $ok !== false && $status >= 200 && $status < 300 ? $body : null;
    }

    /** @return array{checked: int, errors: array<int, array{url: string, status: int}>, inconclusive: int, redirects: int} */
    private function checkLinks(DOMXPath $xpath, string $url, string $host, string $scheme, int $port, string $ip): array
    {
        $results = ['checked' => 0, 'errors' => [], 'inconclusive' => 0, 'redirects' => 0];
        $seen = [];
        foreach ($xpath->query('//a[@href]') as $link) {
            $href = trim($link->getAttribute('href'));
            if ($href === '' || str_starts_with($href, '#') || strlen($href) > 2048) continue;
            try {
                $uri = UriResolver::resolve(new Uri($url), new Uri($href))->withFragment('');
                $linkPort = $uri->getPort() ?? ($uri->getScheme() === 'https' ? 443 : 80);
                if (strtolower($uri->getHost()) !== $host || $uri->getScheme() !== $scheme || $linkPort !== $port || $uri->getUserInfo() !== '') continue;
                $target = (string) $uri;
            } catch (Throwable $e) { continue; }
            if (isset($seen[$target])) continue;
            $seen[$target] = true;
            $curl = curl_init($target);
            curl_setopt_array($curl, [CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 4, CURLOPT_PROXY => '', CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS, CURLOPT_RESOLVE => [$host.':'.$port.':'.(str_contains($ip, ':') ? '['.$ip.']' : $ip)], CURLOPT_USERAGENT => 'Trivo SEO Audit/1.0']);
            $ok = curl_exec($curl);
            $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            curl_close($curl);
            $results['checked']++;
            if ($ok === false || $status === 0 || in_array($status, [403, 405, 429], true)) $results['inconclusive']++;
            elseif ($status >= 400) $results['errors'][] = ['url' => $target, 'status' => $status];
            elseif ($status >= 300) $results['redirects']++;
            if ($results['checked'] >= 10) break;
        }

        return $results;
    }
}
