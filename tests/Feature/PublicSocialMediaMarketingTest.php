<?php

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the social media marketing redesign using the published page record', function () {
    Page::query()->create([
        'title' => 'Social Media Marketing',
        'path' => '/social-media-marketing',
        'status' => 'published',
        'published_at' => now(),
        'seo_title' => 'Social Media Marketing | Trivo',
        'seo_description' => 'Social media services.',
        'blocks' => [['type' => 'legacy_html', 'html' => '<h1>Social Media Marketing</h1><h2>Original services</h2><p>Existing content.</p>']],
    ]);

    $response = $this->get('/social-media-marketing');
    $response->assertOk()
        ->assertSee('<title>Social Media Marketing | Trivo</title>', false)
        ->assertSee('Original services')
        ->assertSee('Platforms we grow')
        ->assertSee('Organic Social &amp; Content', false)
        ->assertSee('Featured Social')
        ->assertSee('Let’s Build Your Strategy')
        ->assertSee('Existing content.')
        ->assertSee('Engage, Convert, and Grow with Strategic Social Media Marketing')
        ->assertDontSee('More about social media marketing');

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
    expect(substr_count($response->getContent(), 'Existing content.'))->toBe(1);
});
