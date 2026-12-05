<?php

use App\Models\Page;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\Redirect;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists indexable public content using the configured canonical origin', function () {
    config(['trivo.canonical_url' => 'https://trivo.in']);
    Page::query()->create(['title' => 'Included', 'path' => '/sample-page', 'status' => 'published']);
    Page::query()->create(['title' => 'Draft', 'path' => '/draft-page', 'status' => 'draft']);
    Page::query()->create(['title' => 'Future page', 'path' => '/future-page', 'status' => 'published', 'published_at' => now()->addDay()]);
    Page::query()->create(['title' => 'Noindex', 'path' => '/hidden-page', 'status' => 'published', 'robots' => 'NOINDEX, follow']);
    Page::query()->create(['title' => 'Excluded', 'path' => '/excluded-page', 'status' => 'published', 'sitemap_include' => false]);
    Page::query()->create(['title' => 'Canonical', 'path' => '/alternate-page', 'status' => 'published', 'canonical_url' => 'https://trivo.in/other-page']);
    Page::query()->create(['title' => 'Redirect', 'path' => '/old-page', 'status' => 'published']);
    Redirect::query()->create(['from_path' => '/old-page', 'to_url' => '/sample-page', 'status_code' => 301, 'is_regex' => false]);
    Post::query()->create(['title' => 'Article', 'slug' => 'article', 'path' => '/blog/article', 'body' => 'Text', 'status' => 'published', 'published_at' => now()->subDay()]);
    Post::query()->create(['title' => 'Future', 'slug' => 'future', 'path' => '/blog/future', 'body' => 'Text', 'status' => 'published', 'published_at' => now()->addDay()]);
    PortfolioItem::query()->create(['title' => 'Case study', 'path' => '/case-study', 'status' => 'published', 'details' => ['case_study' => ['sections' => []]]])->forceFill(['published_at' => now()->subDay()])->save();
    PortfolioItem::query()->create(['title' => 'No layout', 'path' => '/no-layout', 'status' => 'published'])->forceFill(['published_at' => now()->subDay()])->save();

    $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();
    $urls = array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
    expect($urls)->toContain('https://trivo.in/', 'https://trivo.in/sample-page', 'https://trivo.in/blog/article', 'https://trivo.in/case-study')
        ->not->toContain('https://trivo.in/draft-page', 'https://trivo.in/future-page', 'https://trivo.in/hidden-page', 'https://trivo.in/excluded-page', 'https://trivo.in/alternate-page', 'https://trivo.in/old-page', 'https://trivo.in/blog/future', 'https://trivo.in/no-layout', 'https://trivo.in/thank-you');
    expect(count($urls))->toBe(count(array_unique($urls)));
});

it('does not list a fixed page excluded from indexing', function () {
    Page::query()->create(['title' => 'About', 'path' => '/about-us', 'status' => 'published', 'noindex' => true]);
    $this->get('/sitemap.xml')->assertOk()->assertDontSee('/about-us');
});
