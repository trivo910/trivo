<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('makes the audit popup available on public pages', function () {
    $this->get('/contact')->assertOk()
        ->assertSee('id="seo-audit-popup"', false)
        ->assertSee('class="site-header__audit open-seo-audit"', false)
        ->assertSee('action="'.route('free-audit.generate').'"', false);
});

it('connects the homepage audit form and hero button to the report flow', function () {
    $html = $this->get('/')->assertOk()->getContent();
    expect($html)->toContain('home-hero__cta--primary open-seo-audit', 'data-audit-download', 'action="'.route('free-audit.generate').'"', 'name="url"');
});

it('connects the Mumbai SEO website form to the audit popup', function () {
    \App\Models\Page::query()->create([
        'title' => 'SEO Company in Mumbai', 'path' => '/seo-company-mumbai',
        'status' => 'published', 'published_at' => now(), 'blocks' => [],
    ]);

    $this->get('/seo-company-mumbai')->assertOk()
        ->assertSee('data-audit-website-form', false)
        ->assertSee('action="'.route('free-audit').'"', false)
        ->assertSee('aria-controls="seo-audit-popup"', false);
    $this->get('/free-audit?url=https%3A%2F%2Fexample.com')->assertOk()
        ->assertSee('value="https://example.com"', false);
});

it('rejects unsafe and invalid audit targets', function (string $url) {
    $this->from(route('free-audit'))->post(route('free-audit.generate'), ['url' => $url, 'name' => 'Test User', 'email' => 'test@example.com', 'phone' => '1234567890'])
        ->assertRedirect(route('free-audit'))->assertSessionHasErrors('url');
})->with(['http://127.0.0.1/', 'http://localhost/', 'http://[::1]/', 'file:///etc/passwd', 'https://user:pass@example.com/', 'https://example.com:8080/']);

it('requires contact details to request a report', function () {
    $this->from(route('free-audit'))->post(route('free-audit.generate'), ['url' => 'https://example.com'])
        ->assertSessionHasErrors(['name', 'email', 'phone']);
    expect(\App\Models\Lead::query()->count())->toBe(0);
});

it('renders an escaped report when external data contains markup', function () {
    $html = view('seo.pdf', ['url' => 'https://example.com/<script>', 'domain' => 'example.com', 'date' => 'today', 'score' => 0, 'scores' => ['seo' => null, 'performance' => null], 'checks' => [['label' => 'Title', 'status' => 'Warning', 'detail' => '<script>alert(1)</script>']]])->render();
    expect($html)->toContain('&lt;script&gt;')->not->toContain('<script>alert(1)</script>');
});

it('generates a PDF from the report template', function () {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('seo.pdf', ['url' => 'https://example.com', 'domain' => 'example.com', 'date' => 'today', 'score' => 10, 'scores' => ['seo' => null, 'performance' => null], 'checks' => [['label' => 'HTTPS', 'status' => 'Pass', 'detail' => 'Secure']]])->output();
    expect($pdf)->toStartWith('%PDF-');
});

it('shows heading counts and highlights confirmed page errors without exposing heading text', function () {
    $details = ['title' => 'Example', 'description' => '', 'canonical' => '', 'language' => '', 'headingCounts' => ['H1' => 1, 'H2' => 3], 'linkResults' => ['checked' => 2, 'errors' => [['url' => 'https://example.com/missing', 'status' => 404]], 'inconclusive' => 1, 'redirects' => 0], 'missingAlt' => [], 'imageCount' => 0, 'meta' => [], 'screenshot' => null, 'desktopScreenshot' => null, 'metrics' => [], 'opportunities' => []];
    $html = view('seo.pdf', ['url' => 'https://example.com', 'domain' => 'example.com', 'date' => 'today', 'score' => 10, 'scores' => ['seo' => null, 'performance' => null], 'checks' => [['label' => 'Title', 'status' => 'Warning', 'detail' => 'Too short']], 'details' => $details])->render();
    expect($html)->toContain('Heading counts', 'H2', 'https://example.com/missing', '404', 'class="problem"')->not->toContain('Heading outline');
});

it('extracts independent Lighthouse categories and metric scores', function () {
    $report = app(\App\Services\Content\LighthouseReport::class)->parse([
        'categories' => ['performance' => ['score' => 0.58], 'best-practices' => ['score' => 0.96]],
        'audits' => ['largest-contentful-paint' => ['displayValue' => '20.6 s', 'score' => 0.12], 'speed-index' => ['score' => null]],
    ]);
    expect($report['categories']['Performance'])->toBe(58)
        ->and($report['categories']['Best Practices'])->toBe(96)
        ->and($report['categories']['SEO'])->toBeNull()
        ->and($report['metrics']['Largest Contentful Paint'])->toBe(['value' => '20.6 s', 'score' => 0.12])
        ->and($report['metrics']['Speed Index']['value'])->toBeNull();
});

it('requests all Lighthouse categories for both devices and returns their measurements', function () {
    $categories = [];
    foreach (['performance', 'accessibility', 'best-practices', 'seo'] as $id) $categories[$id] = ['score' => 0.9];
    $audits = [];
    foreach (['first-contentful-paint', 'largest-contentful-paint', 'total-blocking-time', 'cumulative-layout-shift', 'speed-index'] as $id) $audits[$id] = ['displayValue' => '1 s', 'score' => 0.9];
    \Illuminate\Support\Facades\Http::fake(['*' => \Illuminate\Support\Facades\Http::response(['lighthouseResult' => compact('categories', 'audits')])]);
    $reports = app(\App\Services\Content\PageSpeedReports::class)->fetch('https://example.com/');
    expect($reports['mobile']['report']['categories']['SEO'])->toBe(90)->and($reports['desktop']['report']['metrics']['Speed Index']['value'])->toBe('1 s');
    \Illuminate\Support\Facades\Http::assertSentCount(2);
    \Illuminate\Support\Facades\Http::assertSent(fn ($request) => str_contains($request->url(), 'strategy=desktop') && substr_count($request->url(), 'category=') === 4);
});

it('rejects incomplete PageSpeed responses instead of generating placeholder scores', function () {
    \Illuminate\Support\Facades\Http::fake(['*' => \Illuminate\Support\Facades\Http::response(['lighthouseResult' => ['categories' => []]])]);
    app(\App\Services\Content\PageSpeedReports::class)->fetch('https://example.com/');
})->throws(\Illuminate\Validation\ValidationException::class);

it('sends SEO audit form details to the configured enquiry inbox', function () {
    \Illuminate\Support\Facades\Bus::fake([\App\Jobs\SendLeadMail::class]);
    \Illuminate\Support\Facades\Mail::fake();
    \App\Models\Setting::query()->create(['key' => 'mail.smtp', 'group' => 'mail', 'value' => [
        'host' => 'smtp.example.test', 'port' => 587, 'encryption' => 'tls',
        'from_email' => 'sender@example.test', 'from_name' => 'Trivo', 'notification_email' => 'inbox@example.test',
    ]]);
    $lead = app(\App\Services\Leads\RecordSeoAuditLead::class)->handle([
        'name' => 'Test Visitor', 'email' => 'visitor@example.test', 'phone' => '+91 99999 99999',
    ], 'https://example.com/', '127.0.0.1');
    \Illuminate\Support\Facades\Bus::assertDispatched(\App\Jobs\SendLeadMail::class, 2);
    $notification = \App\Models\MailLog::query()->where('lead_id', $lead->id)->where('purpose', 'lead_notification')->sole();
    app()->call([new \App\Jobs\SendLeadMail($notification->id), 'handle']);
    \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\LeadMail::class, function ($mail) {
        return ! $mail->thankYou && $mail->hasTo('inbox@example.test')
            && $mail->envelope()->replyTo[0]->address === 'visitor@example.test'
            && str_contains($mail->render(), 'https://example.com/')
            && str_contains($mail->render(), '+91 99999 99999');
    });
    expect($notification->fresh()->status)->toBe('sent');
});
