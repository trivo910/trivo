<?php

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the standalone social media Mumbai page with database SEO settings', function () {
    Page::query()->create([
        'title' => 'Social Media Marketing Agency in Mumbai',
        'path' => '/social-media-marketing-agency-in-mumbai',
        'status' => 'published', 'published_at' => now(),
        'seo_title' => 'Social Mumbai SEO title', 'seo_description' => 'Social Mumbai description',
        'canonical_url' => 'https://trivo.in/social-media-marketing-agency-in-mumbai',
        'robots' => 'noindex, follow',
        'blocks' => [['type' => 'legacy_html', 'html' => '<p>Old imported content</p>']],
    ]);

    $this->get('/social-media-marketing-agency-in-mumbai')->assertOk()
        ->assertSee('trivo-social-page', false)
        ->assertSee('<title>Social Mumbai SEO title</title>', false)
        ->assertSee('Social Mumbai description')
        ->assertSee('https://trivo.in/social-media-marketing-agency-in-mumbai')
        ->assertSee('noindex, follow')
        ->assertSee(route('enquiries.store'))
        ->assertDontSee('Old imported content');
});

it('does not render an unpublished social media Mumbai page', function () {
    Page::query()->create([
        'title' => 'Social Media Marketing Agency in Mumbai',
        'path' => '/social-media-marketing-agency-in-mumbai', 'status' => 'draft',
    ]);

    $this->get('/social-media-marketing-agency-in-mumbai')->assertNotFound();
});
