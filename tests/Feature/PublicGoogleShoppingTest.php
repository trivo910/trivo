<?php

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the Google Shopping redesign without the extra legacy content', function () {
    Page::query()->create([
        'title' => 'Google Shopping',
        'path' => '/google-shopping',
        'status' => 'published',
        'published_at' => now(),
        'seo_title' => 'Google Shopping | Trivo',
        'blocks' => [['type' => 'legacy_html', 'html' => '<h1>Google Shopping</h1><h2>Existing shopping content</h2><p>Original shopping information.</p>']],
    ]);

    $response = $this->get('/google-shopping');
    $response->assertOk()
        ->assertSee('<title>Google Shopping | Trivo</title>', false)
        ->assertSee('Turn Product Searches')
        ->assertSee('Why Google Shopping?')
        ->assertSee('From Product Feed to Profitable Campaigns')
        ->assertSee('images/google-shopping/hero-reference.png')
        ->assertSee('images/google-shopping/merchant-reference.png')
        ->assertSee('Illustrative product feed')
        ->assertDontSee('Original shopping information.')
        ->assertDontSee('More about Google Shopping');

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});
