@extends('layouts.public')
@section('title', 'Free SEO Audit | Trivo')
@section('description', 'Request a free SEO audit from Trivo and discover practical opportunities to improve your search visibility, website performance, and qualified traffic.')
@section('canonical', route('free-audit'))
@section('content')
    <section class="free-audit" aria-labelledby="free-audit-title">
        <div class="free-audit__grid">
            <div class="free-audit__intro">
                <p class="free-audit__eyebrow">FREE SEO AUDIT</p>
                <h1 id="free-audit-title">Find the opportunities your website is missing.</h1>
                <p class="free-audit__lead">Share your details and website to download an automated SEO report and discover opportunities to improve your search visibility.</p>
                <ul class="free-audit__benefits"><li><span aria-hidden="true">✓</span> Technical and on-page SEO review</li><li><span aria-hidden="true">✓</span> Visibility and content opportunities</li><li><span aria-hidden="true">✓</span> A clear, no-obligation discussion</li></ul>
                <button type="button" class="open-seo-audit" aria-haspopup="dialog" aria-controls="seo-audit-popup">Get your free SEO audit <span aria-hidden="true">→</span></button>
            </div>
        </div>
    </section>
@endsection
