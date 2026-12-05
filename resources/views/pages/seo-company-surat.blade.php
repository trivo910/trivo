@extends('layouts.public')

@section('title', $record->seo_title ?: $record->title.' | Trivo')
@section('description', $record->seo_description ?: '')
@section('canonical', $record->canonical_url ?: request()->url())
@section('robots', $record->robots ?: config('seo.default_robots'))

@section('content')
<main class="trivo-seo-page">
    <section class="seo-hero">
        <div class="seo-hero__glow seo-hero__glow--one"></div>
        <div class="seo-hero__glow seo-hero__glow--two"></div>
        <div class="seo-container seo-hero__grid">
            <div class="seo-hero__copy" data-reveal>
                <span class="seo-eyebrow"><span class="seo-eyebrow__dot"></span> LOCAL SEO • SURAT, GUJARAT</span>
                <h1>Turn local searches into <span>real business growth.</span></h1>
                <p class="seo-lead">Grow your visibility, attract qualified customers, and build a stronger presence on Google with a practical SEO strategy from Trivo.</p>
                <div class="seo-actions">
                    <a class="seo-button seo-button--dark open-seo-audit" href="{{ route('free-audit') }}" aria-haspopup="dialog" aria-controls="seo-audit-popup">Get a free SEO audit <span aria-hidden="true">→</span></a>
                    <a class="seo-text-link" href="#seo-services">Explore our services <span aria-hidden="true">→</span></a>
                </div>
                <div class="seo-hero__proof">
                    <div class="seo-proof-avatars" aria-hidden="true"><span>T</span><span>R</span><span>G</span></div>
                    <p><strong>Strategy-led SEO</strong><br><small>Built around your business goals</small></p>
                </div>
            </div>

            <div class="seo-visual" data-reveal aria-label="Illustration of SEO performance analytics">
                <div class="seo-orbit seo-orbit--outer"></div>
                <div class="seo-orbit seo-orbit--inner"></div>
                <div class="seo-visual__spark seo-visual__spark--a">✦</div>
                <div class="seo-visual__spark seo-visual__spark--b">✧</div>
                <div class="seo-dashboard">
                    <div class="seo-dashboard__top"><span></span><span></span><span></span><b>TRIVO / PERFORMANCE</b></div>
                    <div class="seo-dashboard__body">
                        <div class="seo-dashboard__label">Organic performance <i>↗</i></div>
                        <div class="seo-dashboard__metric">+<span data-count="68">68</span>% <small>visibility growth</small></div>
                        <div class="seo-chart">
                            <div class="seo-chart__y"><span>100</span><span>75</span><span>50</span><span>25</span></div>
                            <svg viewBox="0 0 420 150" role="img" aria-label="Rising performance chart">
                                <defs><linearGradient id="seoChartFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#1877e8" stop-opacity=".28"/><stop offset="1" stop-color="#1877e8" stop-opacity="0"/></linearGradient></defs>
                                <path class="seo-chart__area" d="M0 126 C35 118 40 105 75 110 S125 92 155 98 S205 70 235 82 S280 58 310 64 S365 27 420 14 L420 150 L0 150Z"/>
                                <path class="seo-chart__line" d="M0 126 C35 118 40 105 75 110 S125 92 155 98 S205 70 235 82 S280 58 310 64 S365 27 420 14"/>
                                <circle cx="420" cy="14" r="5"/>
                            </svg>
                        </div>
                        <div class="seo-dashboard__footer"><span>Search visibility</span><strong>Trending up ↗</strong></div>
                    </div>
                </div>
                <div class="seo-float-card seo-float-card--rank"><span class="seo-float-card__icon">⌕</span><div><small>Search position</small><strong>Top results</strong></div><b>↗</b></div>
                <div class="seo-float-card seo-float-card--local"><span class="seo-float-card__icon">⌖</span><div><small>Local discovery</small><strong>More nearby leads</strong></div></div>
                <span class="seo-visual__orb"></span>
            </div>
        </div>
        <div class="seo-container seo-hero__bottom">
            <span>SEO THAT MOVES YOUR BUSINESS FORWARD</span><span class="seo-hero__bottom-line"></span><span>01 / 06</span>
        </div>
    </section>

    <section class="seo-trust seo-section">
        <div class="seo-container seo-trust__grid">
            <div data-reveal><span class="seo-kicker">WHY SEO MATTERS</span><h2>Be there when your next customer is <span>searching.</span></h2></div>
            <div class="seo-trust__text" data-reveal><p>People are already looking for products and services like yours. A thoughtful SEO strategy helps your business appear at the right moment, earn trust, and turn relevant visits into enquiries.</p><a class="seo-inline-link" href="#seo-process">See how we work <span>→</span></a></div>
        </div>
        <div class="seo-container seo-benefit-grid">
            <article class="seo-benefit" data-reveal><span>01</span><div class="seo-benefit__icon">⌕</div><h3>Be more visible</h3><p>Improve your presence across relevant Google searches.</p></article>
            <article class="seo-benefit" data-reveal><span>02</span><div class="seo-benefit__icon">↗</div><h3>Attract the right traffic</h3><p>Reach people actively searching for what you offer.</p></article>
            <article class="seo-benefit" data-reveal><span>03</span><div class="seo-benefit__icon">◎</div><h3>Build lasting trust</h3><p>Create a helpful, credible experience for potential customers.</p></article>
            <article class="seo-benefit" data-reveal><span>04</span><div class="seo-benefit__icon">▥</div><h3>Measure real progress</h3><p>Use clear reporting to understand performance and next steps.</p></article>
        </div>
    </section>

    <section class="seo-services seo-section" id="seo-services">
        <div class="seo-container">
            <div class="seo-section-heading" data-reveal><span class="seo-kicker">WHAT WE DO</span><h2>SEO services built for <span>measurable growth.</span></h2><p>From technical foundations to local visibility, we bring the key parts of search optimisation together.</p></div>
            <div class="seo-service-grid">
                <article class="seo-service-card seo-service-card--blue" data-reveal><span class="seo-service-card__number">01</span><div class="seo-service-card__icon">⌕</div><h3>Keyword research & strategy</h3><p>Discover the search terms your customers use and prioritise opportunities aligned with your goals.</p><a href="#seo-audit" aria-label="Discuss keyword research">↗</a></article>
                <article class="seo-service-card seo-service-card--violet" data-reveal><span class="seo-service-card__number">02</span><div class="seo-service-card__icon">▤</div><h3>On-page SEO</h3><p>Improve page structure, titles, content, internal links, and metadata for people and search engines.</p><a href="#seo-audit" aria-label="Discuss on-page SEO">↗</a></article>
                <article class="seo-service-card seo-service-card--amber" data-reveal><span class="seo-service-card__number">03</span><div class="seo-service-card__icon">⌘</div><h3>Technical SEO</h3><p>Strengthen site speed, crawlability, indexing, mobile experience, and technical health.</p><a href="#seo-audit" aria-label="Discuss technical SEO">↗</a></article>
                <article class="seo-service-card seo-service-card--mint" data-reveal><span class="seo-service-card__number">04</span><div class="seo-service-card__icon">⌖</div><h3>Local SEO</h3><p>Improve local discovery through Google Business Profile and consistent business information.</p><a href="#seo-audit" aria-label="Discuss local SEO">↗</a></article>
                <article class="seo-service-card seo-service-card--rose" data-reveal><span class="seo-service-card__number">05</span><div class="seo-service-card__icon">↗</div><h3>Link building & outreach</h3><p>Build authority through relevant, trustworthy links and responsible outreach.</p><a href="#seo-audit" aria-label="Discuss link building">↗</a></article>
                <article class="seo-service-card seo-service-card--slate" data-reveal><span class="seo-service-card__number">06</span><div class="seo-service-card__icon">▥</div><h3>Content & reporting</h3><p>Create useful content and track rankings, traffic, engagement, and conversions.</p><a href="#seo-audit" aria-label="Discuss content and reporting">↗</a></article>
            </div>
        </div>
    </section>

    <section class="seo-process seo-section" id="seo-process">
        <div class="seo-container seo-process__inner">
            <div class="seo-process__intro" data-reveal><span class="seo-kicker">THE TRIVO APPROACH</span><h2>A clear process.<br><span>Consistent progress.</span></h2><p>Good SEO is ongoing work, not a one-time switch. We focus on the right priorities, then refine the strategy as the data comes in.</p><a class="seo-button seo-button--light" href="#seo-audit">Plan my SEO strategy <span>↗</span></a></div>
            <div class="seo-steps">
                <article class="seo-step" data-reveal><span>01</span><div><h3>Discover & audit</h3><p>Understand your website, market, competitors, and current search performance.</p></div></article>
                <article class="seo-step" data-reveal><span>02</span><div><h3>Build the strategy</h3><p>Set priorities around search intent, technical needs, content, and local opportunities.</p></div></article>
                <article class="seo-step" data-reveal><span>03</span><div><h3>Optimise & improve</h3><p>Implement improvements and keep refining the pages that matter most.</p></div></article>
                <article class="seo-step" data-reveal><span>04</span><div><h3>Measure & grow</h3><p>Review performance, share insights, and identify the next growth opportunities.</p></div></article>
            </div>
        </div>
    </section>

    <section class="seo-local seo-section">
        <div class="seo-container seo-local__grid">
            <div class="seo-local__copy" data-reveal><span class="seo-kicker">LOCAL KNOWLEDGE. BIGGER REACH.</span><h2>Make your business easier to find in <span>Surat.</span></h2><p>Whether you serve customers across Surat or in a specific neighbourhood, local SEO can help your business appear for relevant nearby searches.</p>
                <ul class="seo-check-list"><li>Google Business Profile optimisation</li><li>Local keyword and landing-page strategy</li><li>Business listing consistency</li><li>Review and reputation guidance</li></ul>
            </div>
            <div class="seo-map-card" data-reveal><div class="seo-map-card__rings"></div><div class="seo-map-card__pin">⌖</div><div class="seo-map-card__label"><small>LOCAL SEARCH FOCUS</small><strong>Surat, Gujarat</strong><span>Connect with customers nearby</span></div><div class="seo-map-card__tag seo-map-card__tag--one">Local visibility</div><div class="seo-map-card__tag seo-map-card__tag--two">Relevant searches</div></div>
        </div>
    </section>

    <section class="seo-industries seo-section">
        <div class="seo-container">
            <div class="seo-section-heading" data-reveal><span class="seo-kicker">WHO WE HELP</span><h2>SEO for the businesses <span>building Surat.</span></h2><p>We shape the strategy around your audience, industry, and business model.</p></div>
            <div class="seo-industry-grid">
                <div data-reveal>Real estate & property <span>↗</span></div><div data-reveal>Healthcare & clinics <span>↗</span></div>
                <div data-reveal>Education & institutions <span>↗</span></div><div data-reveal>Fashion & textiles <span>↗</span></div>
                <div data-reveal>Local service providers <span>↗</span></div><div data-reveal>Manufacturing & B2B <span>↗</span></div>
                <div data-reveal>Restaurants & hospitality <span>↗</span></div><div data-reveal>IT & professional services <span>↗</span></div>
            </div>
        </div>
    </section>

    <section class="seo-cta-band">
        <div class="seo-container seo-cta-band__inner" data-reveal><div><span class="seo-kicker">READY FOR YOUR NEXT GROWTH STAGE?</span><h2>Let's make your next customer <span>find you first.</span></h2><p>Start with a conversation about your website, your goals, and the opportunities ahead.</p></div><a class="seo-button seo-button--dark" href="#seo-audit">Talk to our SEO team <span>↗</span></a></div>
    </section>

    <section class="seo-faq seo-section">
        <div class="seo-container seo-faq__grid">
            <div data-reveal><span class="seo-kicker">GOOD QUESTIONS</span><h2>SEO, explained <span>simply.</span></h2><p>Have a question about growing your search visibility? Start here.</p></div>
            <div class="seo-accordion" data-reveal>
                <details><summary>How long does SEO take to show results?<span>+</span></summary><p>SEO is a long-term process. Timing depends on your website, competition, market, and the work required. We focus on building a strong foundation and tracking progress over time.</p></details>
                <details><summary>Do you provide local SEO in Surat?<span>+</span></summary><p>Yes. Local SEO can include Google Business Profile improvements, local keyword research, location-focused content, and business listing consistency.</p></details>
                <details><summary>Will I receive SEO performance reports?<span>+</span></summary><p>Reporting should make progress understandable. We review relevant measures such as organic visibility, traffic, keyword performance, and enquiries.</p></details>
                <details><summary>Is SEO a one-time service?<span>+</span></summary><p>SEO usually requires ongoing monitoring and improvement because search results, competitors, and customer behaviour change over time.</p></details>
                <details><summary>How do I get started with Trivo?<span>+</span></summary><p>Request a free initial SEO audit using the form below. Our team can then discuss your website and potential next steps.</p></details>
            </div>
        </div>
    </section>

    <section class="seo-audit seo-section" id="seo-audit">
        <div class="seo-container seo-audit__grid">
            <div class="seo-audit__copy" data-reveal><span class="seo-kicker">YOUR FIRST STEP</span><h2>Get a clearer picture of your <span>SEO opportunities.</span></h2><p>Tell us a little about your business. Our team will follow up to discuss your website and the next steps for improving search visibility.</p><div class="seo-audit__note"><span>✳</span><p><strong>No-obligation conversation</strong><br><small>Share your goals and get a practical starting point.</small></p></div></div>
            <form class="seo-audit-form" method="POST" action="{{ route('enquiries.store') }}">
                @csrf
                <input type="hidden" name="form" value="audit">
                @include('partials.enquiry-honeypot')
                @include('partials.enquiry-errors', ['formKey' => 'audit'])
                <span class="seo-kicker">FREE SEO AUDIT REQUEST</span><h3>Let's talk about your growth.</h3>
                <label for="seo-name">Your name</label><input id="seo-name" name="name" type="text" placeholder="Enter your name" required>
                <label for="seo-email">Work email</label><input id="seo-email" name="email" type="email" placeholder="you@company.com" required>
                <label for="seo-phone">Phone number</label><input id="seo-phone" name="phone" type="tel" placeholder="+91" required>
                <label for="seo-website">Website URL <span>(optional)</span></label><input id="seo-website" name="site_url" type="url" placeholder="https://yourwebsite.com" value="{{ old('site_url') }}">
                <label for="seo-message">What would you like to improve?</label><textarea id="seo-message" name="message" rows="3" placeholder="Tell us about your business goals"></textarea>
                <button class="seo-button seo-button--dark" type="submit">Request my free audit <span>↗</span></button>
                <small class="seo-form-note">By submitting, you agree to be contacted by the Trivo team about your enquiry.</small>
            </form>
        </div>
    </section>
</main>

<script nonce="{{ request()->attributes->get('csp_nonce') }}">
(() => {
    const root = document.querySelector('.trivo-seo-page');
    if (!root || root.dataset.motionReady) return;
    root.dataset.motionReady = 'true';

    const items = root.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(item => observer.observe(item));
    } else {
        items.forEach(item => item.classList.add('is-visible'));
    }
})();
</script>
@endsection
