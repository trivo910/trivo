<?php

use App\Models\Page;
use App\Services\Content\PaidSearchPageLayout;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('normalizes imported checkmarks in paid search lists', function () {
    $html = app(PaidSearchPageLayout::class)->render('<h4>Introduction</h4><p>Introduction.</p><h4>Benefits of Paid Search Marketing</h4><p>✅ <strong>Instant Visibility</strong> – Benefit.<br>✔ Cost Control</p><h4>Best Practices for Success</h4><ul><li><strong>✓ Choose Keywords</strong> – Practice.</li></ul>');

    expect($html)->toContain('Instant Visibility', 'Cost Control', 'Choose Keywords')
        ->not->toContain('✅', '✔', '✓');
});

it('renders and orders the paid search content without dropping its source copy', function () {
    Page::query()->create([
        'title' => 'Paid Search Marketing',
        'path' => '/paid-search-marketing',
        'status' => 'published',
        'published_at' => now(),
        'seo_title' => 'Paid Search | Trivo',
        'blocks' => [['type' => 'legacy_html', 'html' => '<h4>What is Paid Search Marketing?</h4><p>Original explanation.</p><ul><li>Keyword Selection</li><li>Ad Display</li></ul><h4>Benefits of Paid Search Marketing</h4><p><strong>Instant Visibility</strong> – Original benefit.<br><strong>Cost Control</strong> – Original budget copy.</p><h4>Best Practices for Success</h4><p>Choose the Right Keywords<br>Use Ad Extensions</p><h4>Paid Advertising Platforms We Specialize In</h4><ul><li>Google Ads</li><li>YouTube Advertising</li></ul><h4>Our Proven Paid Search Strategy</h4><p>1. In-depth Keyword Research<br>2. Competitor Analysis</p><h4>Why Invest in Paid Search Marketing?</h4><ul><li>Pay only for real clicks</li></ul><h6>The Power of Paid Search Advertising</h6><h4>Why Paid Search Ads Deliver Exceptional Results</h4><h5>38% Increase in Brand Awareness</h5><p>Original result description.</p>']],
    ]);

    $response = $this->get('/paid-search-marketing');
    $response->assertOk()
        ->assertSee('<title>Paid Search | Trivo</title>', false)
        ->assertSee('Original explanation.')
        ->assertSee('Original budget copy.')
        ->assertSee('Original result description.')
        ->assertSee('Explore Our Services')
        ->assertSee('Get a Free Consultation');

    $html = $response->getContent();
    expect(substr_count($html, '<h1'))->toBe(1)
        ->and(strpos($html, 'Why Invest in Paid Search Marketing?'))->toBeLessThan(strpos($html, 'Our Proven Paid Search Strategy'))
        ->and(strpos($html, 'Our Proven Paid Search Strategy'))->toBeLessThan(strpos($html, 'Paid Advertising Platforms We Specialize In'))
        ->and(strpos($html, 'Paid Advertising Platforms We Specialize In'))->toBeLessThan(strpos($html, 'Benefits of Paid Search Marketing'));
});
