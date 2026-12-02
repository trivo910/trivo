<?php

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the standalone Mumbai design with database SEO metadata', function () {
    Page::query()->create([
        'title' => 'Digital Marketing Agency in Mumbai',
        'path' => '/digital-marketing-agency-in-mumbai',
        'status' => 'published', 'published_at' => now(),
        'seo_title' => 'Mumbai SEO title', 'seo_description' => 'Mumbai SEO description',
        'canonical_url' => 'https://trivo.in/digital-marketing-agency-in-mumbai',
        'robots' => 'noindex, follow',
        'blocks' => [['type' => 'legacy_html', 'html' => '<p>Old imported content</p>']],
    ]);

    $this->get('/digital-marketing-agency-in-mumbai')->assertOk()
        ->assertSee('class="trivo-mumbai-page"', false)
        ->assertSee('<title>Mumbai SEO title</title>', false)
        ->assertSee('Mumbai SEO description')
        ->assertSee('https://trivo.in/digital-marketing-agency-in-mumbai')
        ->assertSee('noindex, follow')
        ->assertSee(route('enquiries.store'))
        ->assertDontSee('Old imported content');
});

it('does not expose an unpublished Mumbai page', function () {
    Page::query()->create([
        'title' => 'Digital Marketing Agency in Mumbai',
        'path' => '/digital-marketing-agency-in-mumbai', 'status' => 'draft',
    ]);

    $this->get('/digital-marketing-agency-in-mumbai')->assertNotFound();
});
