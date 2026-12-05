<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\Redirect;
use App\Support\RedirectPaths;
use DOMDocument;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $base = rtrim((string) config('trivo.canonical_url'), '/');
        $fixedPaths = ['/', '/about-us', '/services', '/meet-the-team', '/awards', '/career',
            '/portfolio', '/contact', '/free-audit', '/blog', '/privacy-policy', '/terms-conditions', '/return-refund-policy'];
        $redirects = Redirect::query()->where('is_regex', false)->pluck('from_path')->all();
        $entries = [];

        $add = function (string $path, ?Model $record = null) use (&$entries, $base, $redirects): void {
            if (($path !== '/' && ! RedirectPaths::source($path))
                || str_contains($path, '?') || str_contains($path, '#') || in_array($path, $redirects, true)) {
                return;
            }
            $url = $base.$path;
            if ($record && (($record instanceof Page && $record->published_at?->isFuture())
                || ! $record->sitemap_include || $record->noindex
                || preg_match('/(?:^|[,\s])noindex(?:$|[,\s])/i', (string) $record->robots)
                || ($record->canonical_url && rtrim((string) $record->canonical_url, '/') !== rtrim($url, '/')))) {
                return;
            }
            $entries[$url] = $record?->updated_at?->toAtomString();
        };

        $pages = Page::query()->where('status', 'published')->get();
        $pagesByPath = $pages->keyBy('path');
        foreach ($fixedPaths as $path) {
            $add($path, $pagesByPath->get($path));
        }

        foreach ($pages as $page) {
            if ((! $page->published_at || $page->published_at->isPast())
                && ! in_array($page->path, $fixedPaths, true)
                && ! in_array($page->path, ['/thank-you', '/search-engine-optimization-preview'], true)
                && ! str_starts_with($page->path, '/preview/')
                && ! str_starts_with($page->path, '/blog/')
                && ! str_starts_with($page->path, '/portfolio/')) {
                $add($page->path, $page);
            }
        }

        foreach (Post::query()->articles()->where('status', 'published')->where('published_at', '<=', now())->get() as $post) {
            if (! in_array($post->path, $fixedPaths, true) && ! $pagesByPath->has($post->path)
                && ! str_starts_with($post->path, '/portfolio/')
                && (! str_starts_with($post->path, '/blog/') || preg_match('#^/blog/[^/]+/?$#', $post->path))) {
                $add($post->path, $post);
            }
        }

        foreach (PortfolioItem::query()->where('status', 'published')->where('published_at', '<=', now())->get() as $portfolio) {
            if ($portfolio->path && is_array($portfolio->details['case_study'] ?? null)
                && ! in_array($portfolio->path, $fixedPaths, true)
                && ! str_starts_with($portfolio->path, '/blog/')
                && ! str_starts_with($portfolio->path, '/portfolio/')) {
                $add($portfolio->path, $portfolio);
            }
        }

        // The sitemap protocol limits each sitemap to 50,000 URLs.
        abort_if(count($entries) > 50000, 503, 'Sitemap exceeds the single-file URL limit.');
        ksort($entries);
        $xml = new DOMDocument('1.0', 'UTF-8');
        $urlset = $xml->createElementNS('http://www.sitemaps.org/schemas/sitemap/0.9', 'urlset');
        $xml->appendChild($urlset);
        foreach ($entries as $url => $lastModified) {
            $item = $xml->createElement('url');
            $location = $xml->createElement('loc');
            $location->appendChild($xml->createTextNode($url));
            $item->appendChild($location);
            if ($lastModified) {
                $modified = $xml->createElement('lastmod');
                $modified->appendChild($xml->createTextNode($lastModified));
                $item->appendChild($modified);
            }
            $urlset->appendChild($item);
        }

        $document = $xml->saveXML();
        abort_if($document === false || strlen($document) > 52428800, 503, 'Sitemap exceeds the single-file size limit.');

        return response($document, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
