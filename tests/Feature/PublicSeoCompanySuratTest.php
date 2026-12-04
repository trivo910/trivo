<?php

use App\Models\Lead;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the standalone Surat page with published database SEO settings', function () {
    Page::query()->create([
        'title' => 'SEO Company in Surat', 'path' => '/seo-company-surat',
        'status' => 'published', 'published_at' => now(),
        'seo_title' => 'Surat SEO title', 'seo_description' => 'Surat SEO description.',
        'canonical_url' => 'https://trivo.in/seo-company-surat', 'robots' => 'noindex, follow',
        'blocks' => [['type' => 'legacy_html', 'html' => '<p>Old database body</p>']],
    ]);

    $this->get('/seo-company-surat')->assertOk()
        ->assertSee('class="trivo-seo-page"', false)
        ->assertSee('<title>Surat SEO title</title>', false)
        ->assertSee('Surat SEO description.')
        ->assertSee('https://trivo.in/seo-company-surat')
        ->assertSee('noindex, follow')
        ->assertSee(route('enquiries.store'))
        ->assertDontSee('Old database body');
});

it('does not render an unpublished Surat page', function () {
    Page::query()->create(['title' => 'Surat', 'path' => '/seo-company-surat', 'status' => 'draft']);
    $this->get('/seo-company-surat')->assertNotFound();
});

it('retains the website supplied with an audit enquiry', function () {
    $this->post(route('enquiries.store'), [
        'form' => 'audit', 'name' => 'Test User', 'email' => 'test@example.com',
        'phone' => '1234567890', 'site_url' => 'https://example.com', 'message' => 'Please review',
    ])->assertRedirect(route('thank-you'));

    expect(Lead::query()->firstOrFail()->message)->toContain('Please review', 'https://example.com');
});

it('serves the free SEO audit form from the shared audit link', function () {
    $this->get(route('free-audit'))->assertOk()
        ->assertSee('Free SEO Audit')
        ->assertSee('name="phone"', false)
        ->assertSee(route('free-audit.generate'), false);
});

it('offers the Surat page as a noindex preview', function () {
    $this->get('/preview/seo-surat')->assertNotFound();
    $this->get('/preview/seo-company-surat')->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertSee('class="trivo-seo-page"', false);
});

it('renders the Bahrain standalone template for its published record', function () {
    Page::query()->create([
        'title' => 'Bahrain', 'path' => '/marketing-agency-in-bahrain',
        'status' => 'published', 'published_at' => now(), 'seo_title' => 'Bahrain SEO',
        'blocks' => [['type' => 'legacy_html', 'html' => '<p>Old Bahrain body</p>']],
    ]);
    $this->get('/marketing-agency-in-bahrain')->assertOk()
        ->assertSee('class="bh-redesign"', false)
        ->assertSee('<title>Bahrain SEO</title>', false)
        ->assertDontSee('Old Bahrain body');
});
