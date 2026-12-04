<?php

namespace App\Services\Content;

class LighthouseReport
{
    public function parse(array $result): array
    {
        $categories = [];
        foreach (['performance' => 'Performance', 'accessibility' => 'Accessibility', 'best-practices' => 'Best Practices', 'seo' => 'SEO'] as $id => $label) {
            $score = data_get($result, 'categories.'.$id.'.score');
            $categories[$label] = is_numeric($score) && $score >= 0 && $score <= 1 ? (int) round($score * 100) : null;
        }
        $metrics = [];
        foreach (['first-contentful-paint' => 'First Contentful Paint', 'largest-contentful-paint' => 'Largest Contentful Paint', 'total-blocking-time' => 'Total Blocking Time', 'cumulative-layout-shift' => 'Cumulative Layout Shift', 'speed-index' => 'Speed Index'] as $id => $label) {
            $audit = data_get($result, 'audits.'.$id, []);
            $score = $audit['score'] ?? null;
            $metrics[$label] = [
                'value' => is_string($audit['displayValue'] ?? null) ? mb_substr($audit['displayValue'], 0, 80) : null,
                'score' => is_numeric($score) && $score >= 0 && $score <= 1 ? (float) $score : null,
            ];
        }

        return ['categories' => $categories, 'metrics' => $metrics];
    }
}
