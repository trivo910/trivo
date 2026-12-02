@extends('layouts.public')

@section('title', $record->seo_title ?: $record->title.' | Trivo')
@section('description', $record->seo_description ?: '')
@section('canonical', $record->canonical_url ?: request()->url())
@section('robots', $record->robots ?: config('seo.default_robots'))

@section('pageStyles')
    @vite('resources/css/marketing-agency-in-bahrain.css')
@endsection

@section('content')
<article class="bh-redesign" aria-labelledby="bh-page-title">
    <section class="bh-hero" id="top">
        <div class="bh-container bh-hero__grid">
            <div class="bh-hero__copy">
                <p class="bh-eyebrow"><span class="bh-eyebrow__dot"></span> DIGITAL GROWTH PARTNER <span class="bh-eyebrow__divider">/</span> BAHRAIN</p>
                <h1 id="bh-page-title">Marketing that moves <span>Bahrain businesses</span> forward.</h1>
                <p class="bh-hero__lead">Your trusted marketing agency in Bahrain for digital marketing, SEO, AEO, GEO SEO and social media campaigns built around meaningful business growth.</p>
                <div class="bh-actions">
                    <a class="bh-button bh-button--primary" href="#bh-contact">Talk to a growth expert <span aria-hidden="true">↗</span></a>
                    <a class="bh-text-link" href="#bh-services">Explore our services <span aria-hidden="true">→</span></a>
                </div>
                <div class="bh-hero__note"><span aria-hidden="true">✳</span> Strategy first. Creative always. Results you can measure.</div>
            </div>
            <div class="bh-hero__visual" aria-label="Illustration of a marketing growth dashboard">
                <div class="bh-visual__orbit bh-visual__orbit--one"></div><div class="bh-visual__orbit bh-visual__orbit--two"></div>
                <div class="bh-visual__topline"><span>BUILT FOR AMBITION</span><span>MANAMA · BAHRAIN · BEYOND</span></div>
                <div class="bh-growth-card">
                    <div class="bh-growth-card__head"><span class="bh-mini-label">GROWTH OVERVIEW</span><span class="bh-growth-card__status"><i></i> Strategy in motion</span></div>
                    <p>Make every<br>move <em>count.</em></p>
                    <div class="bh-chart" aria-hidden="true"><i style="--h:25%"></i><i style="--h:38%"></i><i style="--h:32%"></i><i style="--h:48%"></i><i style="--h:56%"></i><i style="--h:51%"></i><i style="--h:70%"></i><i style="--h:82%"></i><i style="--h:94%"></i></div>
                    <div class="bh-growth-card__foot"><span>VISIBILITY</span><span>ENGAGEMENT</span><span>GROWTH</span></div>
                </div>
                <div class="bh-float-tag bh-float-tag--top"><span>↗</span><div><b>Smarter visibility</b><small>Be found where it matters</small></div></div>
                <div class="bh-float-tag bh-float-tag--bottom"><span>◎</span><div><b>Local understanding</b><small>Built for Bahrain’s market</small></div></div>
                <div class="bh-visual__spark">✳</div>
            </div>
        </div>
        <div class="bh-hero__bottomline"><span>01 / LOCAL INSIGHT</span><span>02 / CONNECTED STRATEGY</span><span>03 / MEASURABLE GROWTH</span></div>
    </section>

    <section class="bh-trust" aria-label="Trusted client partnerships">
        <div class="bh-container bh-trust__inner">
            <div class="bh-trust__intro"><p class="bh-eyebrow">TRUSTED PARTNERSHIPS</p><h2>Good company<br><span>to grow with.</span></h2></div>
            <div class="bh-trust__logos">
                @php
                    $bahrainClientLogos = [
                        ['Sanjari-2.png', 'Sanjari'], ['Polla-Tech.png', 'Polla Tech'], ['Al-Bushra.png', 'Al Bushra'],
                        ['Mumbai-Darshan.png', 'Mumbai Darshan'], ['Brady-Morris.png', 'Brady Morris'], ['Stock-Sovet.png', 'Stock Sovet'],
                        ['Stop-Over.png', 'Stop Over'], ['Quba-Dates.png', 'Quba Dates'], ['Medikash.png', 'Medikash'],
                        ['MYVN.png', 'MYVN'], ['Al-Arafat.png', 'Al-Arafat'], ['Al-Rida.png', 'Al-Rida'],
                        ['Gulshan-Tours.png', 'Gulshan Tours'], ['Global-Duniya.png', 'Global Duniya'],
                    ];
                @endphp
                @foreach ($bahrainClientLogos as [$logo, $name])
                    <div class="bh-logo"><img src="{{ asset('wp-content/uploads/2026/03/' . $logo) }}" alt="{{ $name }}" loading="lazy"></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bh-intro bh-section">
        <div class="bh-container bh-intro__grid">
            <div class="bh-section-index"><span>01</span><span>LOCAL INSIGHT</span></div>
            <div class="bh-intro__heading"><p class="bh-eyebrow">GROW WITH THE RIGHT PARTNER</p><h2>Good marketing gets attention. <span>Great marketing earns growth.</span></h2></div>
            <div class="bh-intro__body"><p>Bahrain’s digital landscape moves quickly. Customers use search engines, social platforms and online reviews to decide which brands deserve their attention. Visibility matters—but trust, relevance and a clear strategy turn attention into measurable business results.</p><p>Whether you are a startup in Manama, a retail brand, a restaurant, a corporate service provider or an online store, we shape campaigns around your audience and ambitions.</p><a class="bh-text-link" href="#bh-services">See how we help <span>→</span></a></div>
        </div>
    </section>

    <section class="bh-services bh-section" id="bh-services">
        <div class="bh-container">
            <div class="bh-section-heading">
                <div class="bh-section-index"><span>02</span><span>WHAT WE DO</span></div>
                <div><p class="bh-eyebrow">ONE CONNECTED STRATEGY</p><h2>Every channel.<br><span>Working harder.</span></h2></div>
                <p class="bh-section-heading__aside">From first impression to final conversion, our digital marketing solutions work together to move your business forward.</p>
            </div>
            <div class="bh-service-grid">
                <article class="bh-service-card bh-service-card--feature"><span class="bh-card-number">01 / PAID & ORGANIC</span><span class="bh-service-icon">↗</span><h3>Digital Marketing in Bahrain</h3><p>Result-focused Google Ads, Meta Ads, landing pages and analytics designed to generate visibility, leads and conversions.</p><a href="{{ url('/contact') }}">Explore service <span>↗</span></a></article>
                <article class="bh-service-card"><span class="bh-card-number">02 / SEARCH</span><span class="bh-service-icon">⌕</span><h3>SEO in Bahrain</h3><p>Build sustainable search visibility and help customers find your business at the moment they need you.</p><a href="{{ url('/search-engine-optimization') }}">Explore service <span>↗</span></a></article>
                <article class="bh-service-card"><span class="bh-card-number">03 / SOCIAL</span><span class="bh-service-icon">▧</span><h3>Social Media Marketing</h3><p>Engaging content, considered creative and targeted campaigns across Instagram, Facebook, LinkedIn and TikTok.</p><a href="{{ url('/social-media-marketing') }}">Explore service <span>↗</span></a></article>
                <article class="bh-service-card"><span class="bh-card-number">04 / STORYTELLING</span><span class="bh-service-icon">✳</span><h3>Content & Brand Communication</h3><p>High-quality storytelling that gives your brand a clear voice and builds lasting audience trust.</p><a href="{{ url('/contact') }}">Explore service <span>↗</span></a></article>
                <article class="bh-service-card bh-service-card--wide"><span class="bh-card-number">05 / DIGITAL EXPERIENCE</span><span class="bh-service-icon">▱</span><h3>Website & Funnel Optimization</h3><p>Fast, responsive and conversion-friendly digital experiences shaped around how your audience behaves.</p><a href="{{ url('/contact') }}">Explore service <span>↗</span></a></article>
            </div>
        </div>
    </section>

    <section class="bh-search bh-section">
        <div class="bh-container">
            <div class="bh-section-heading bh-section-heading--search">
                <div class="bh-section-index"><span>03</span><span>SEARCH, REIMAGINED</span></div>
                <div><p class="bh-eyebrow">BE VISIBLE WHERE DECISIONS BEGIN</p><h2>SEO that keeps your business <span>impossible to overlook.</span></h2></div>
                <p class="bh-section-heading__aside">Search is no longer just a list of links. We help Bahrain businesses strengthen their visibility across traditional search, local discovery and AI-powered answers.</p>
            </div>
            <div class="bh-search-list">
                <article class="bh-search-row"><div class="bh-search-row__num">01</div><div class="bh-search-row__copy"><h3>AEO <span>— Answer Engine Optimization</span></h3><p>Help your business become the answer when people ask questions on Google, ChatGPT, Siri, Gemini and other platforms.</p><div class="bh-pills"><span>Rich answers & featured snippets</span><span>FAQ and conversational search</span><span>Voice query intent</span></div></div><div class="bh-search-art bh-search-art--answer"><div class="bh-search-art__window"><i></i><i></i><i></i><b>?</b><span></span><span></span></div><div class="bh-search-art__bubble">A</div></div></article>
                <article class="bh-search-row"><div class="bh-search-row__num">02</div><div class="bh-search-row__copy"><h3>GEO SEO <span>— Location-based visibility</span></h3><p>Connect with customers searching for services near them, in Bahrain and across Manama.</p><div class="bh-pills"><span>Bahrain-specific keywords</span><span>Google Maps and local listings</span><span>Arabic + English targeting, when relevant</span></div></div><div class="bh-search-art bh-search-art--geo"><div class="bh-map-pin">⌖</div><div class="bh-map-line"></div><div class="bh-map-dot"></div></div></article>
                <article class="bh-search-row"><div class="bh-search-row__num">03</div><div class="bh-search-row__copy"><h3>AI-enhanced SEO <span>— Built for what’s next</span></h3><p>Strengthen the signals that help your brand stay relevant as search experiences evolve.</p><div class="bh-pills"><span>Topical authority and content clusters</span><span>Brand mentions and visibility</span><span>Structured data and schema</span></div></div><div class="bh-search-art bh-search-art--ai"><div class="bh-ai-core">AI</div><i></i><i></i><i></i><i></i></div></article>
            </div>
        </div>
    </section>

    <section class="bh-difference bh-section">
        <div class="bh-container bh-difference__grid">
            <div class="bh-section-index"><span>04</span><span>THE TRIVO DIFFERENCE</span></div>
            <div class="bh-difference__headline"><p class="bh-eyebrow">LOCAL RELEVANCE. GLOBAL-LEVEL THINKING.</p><h2>Clear direction.<br><span>Confident growth.</span></h2><p>We bring clear decisions, strong creative execution and transparent performance reviews to every engagement.</p><a class="bh-button bh-button--light" href="#bh-contact">Let’s plan your growth <span>↗</span></a></div>
            <div class="bh-difference__points">
                <div><span>01</span><p>Strategies designed for the Bahrain market</p><b>↗</b></div>
                <div><span>02</span><p>Performance focus, not activity for activity’s sake</p><b>↗</b></div>
                <div><span>03</span><p>Premium creative direction and content quality</p><b>↗</b></div>
                <div><span>04</span><p>Transparent reporting and monthly progress reviews</p><b>↗</b></div>
                <div><span>05</span><p>Expertise across SEO, GEO SEO and AEO</p><b>↗</b></div>
                <div><span>06</span><p>Global marketing experience, applied with purpose</p><b>↗</b></div>
            </div>
            <div class="bh-difference__decoration" aria-hidden="true">✳</div>
        </div>
    </section>

    <section class="bh-contact bh-section" id="bh-contact">
        <div class="bh-container bh-contact__grid">
            <div class="bh-contact__copy"><p class="bh-eyebrow">READY WHEN YOU ARE</p><h2>Let’s make your next growth chapter <span>count.</span></h2><p>Tell us where you want to go. We’ll help you find the right way to get there.</p><div class="bh-contact__assurance"><span>✳</span> No pressure. Just a useful first conversation.</div></div>
            <form class="bh-form" data-lead-form method="POST" action="{{ url('/enquiries') }}" aria-label="Get in touch about marketing in Bahrain">
                @csrf
                <input type="hidden" name="form" value="contact">
                <div class="bh-form__honeypot" aria-hidden="true"><label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="bh-form__top"><span>START A CONVERSATION</span><span>BAHRAIN / 2026</span></div>
                <h3>Tell us about your goals.</h3>
                <div class="bh-form__progress" aria-hidden="true"></div>
                <div class="bh-form__fields">
                    <label><span>Name</span><input name="name" placeholder="Your name" autocomplete="name" maxlength="150" required></label>
                    <label><span>Work email</span><input type="email" name="email" placeholder="you@company.com" autocomplete="email" maxlength="254" required></label>
                    <label><span>Company</span><input name="company" placeholder="Company name" autocomplete="organization" maxlength="255"></label>
                    <label><span>Phone</span><input type="tel" name="phone" placeholder="Phone number" autocomplete="tel" maxlength="50" required></label>
                    <label class="bh-form__message"><span>What can we help you with?</span><textarea name="message" placeholder="Tell us a little about your goals..." maxlength="10000" required></textarea></label>
                </div>
                <button class="bh-button bh-button--primary bh-form__submit" type="submit">Start a conversation <span>↗</span></button>
                <p class="bh-form__privacy">We’ll only use your details to respond to your enquiry.</p>
            </form>
        </div>
    </section>
</article>
@endsection
