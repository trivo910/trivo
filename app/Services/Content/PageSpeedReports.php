<?php

namespace App\Services\Content;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Throwable;

class PageSpeedReports
{
    public function fetch(string $url): array
    {
        $requests = [];
        foreach (['mobile', 'desktop'] as $device) {
            $query = array_filter(['url' => $url, 'strategy' => $device, 'key' => config('services.pagespeed.key')], fn ($value) => $value !== null && $value !== '');
            $requests[$device] = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986).'&category=performance&category=accessibility&category=best-practices&category=seo';
        }
        try {
            $responses = Http::pool(fn (Pool $pool) => [
                $pool->as('mobile')->connectTimeout(10)->timeout(100)->get($requests['mobile']),
                $pool->as('desktop')->connectTimeout(10)->timeout(100)->get($requests['desktop']),
            ]);
        } catch (Throwable $e) {
            throw ValidationException::withMessages(['url' => 'Google PageSpeed could not be reached. Please try again later.']);
        }
        $results = [];
        foreach (['mobile', 'desktop'] as $device) {
            $response = $responses[$device] ?? null;
            if (! $response instanceof Response) {
                throw ValidationException::withMessages(['url' => 'Google PageSpeed did not respond for '.$device.'. Please try again later.']);
            }
            if (! $response->successful()) {
                $status = $response->status();
                $message = match ($status) {
                    400 => 'Google could not analyze this URL. Please check that it is publicly accessible.',
                    401, 403 => 'Google PageSpeed rejected the API credentials or access settings.',
                    429 => 'Google PageSpeed quota or rate limit was reached. Please try again later.',
                    default => 'Google PageSpeed returned an error (HTTP '.$status.'). Please try again later.',
                };
                throw ValidationException::withMessages(['url' => $message]);
            }
            $raw = $response->json('lighthouseResult');
            $report = app(LighthouseReport::class)->parse(is_array($raw) ? $raw : []);
            if (in_array(null, $report['categories'], true) || collect($report['metrics'])->contains(fn ($metric) => $metric['value'] === null)) {
                throw ValidationException::withMessages(['url' => 'Google PageSpeed returned an incomplete '.$device.' analysis. Please try again later.']);
            }
            $results[$device] = ['raw' => $raw, 'report' => $report];
        }

        return $results;
    }
}
