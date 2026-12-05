<?php

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the Amazon Shopping page without extra legacy content', function () {
    Page::query()->create([
        'title' => 'Amazon Shopping',
        'path' => '/amazon-shopping',
        'status' => 'published',
        'published_at' => now(),
        'seo_title' => 'Amazon Shopping | Trivo',
        'blocks' => [['type' => 'legacy_html', 'html' => '<h1>Amazon Shopping</h1><h2>Existing Amazon content</h2><p>Original service information.</p>']],
    ]);

    $response = $this->get('/amazon-shopping');
    $response->assertOk()
        ->assertSee('<title>Amazon Shopping | Trivo</title>', false)
        ->assertSee('Your Ultimate')
        ->assertSee('Amazon Shopping Categories')
        ->assertSee('Exclusive Amazon Services')
        ->assertSee('Why Shop on Amazon?')
        ->assertSee('How to Shop on Amazon')
        ->assertSee('Clients we work with')
        ->assertSee('images/amazon-shopping/hero-reference.png')
        ->assertSee('Illustrative dashboard')
        ->assertDontSee('Original service information.')
        ->assertDontSee('More about Amazon Shopping');

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});
