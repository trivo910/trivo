@extends('layouts.public')

@section('title', $record->seo_title ?: $record->title.' | Trivo')
@section('description', $record->seo_description ?: '')
@section('canonical', $record->canonical_url ?: request()->url())
@section('robots', $record->robots ?: config('seo.default_robots'))

@section('content')
<main class="trivo-mumbai-page">
    <section class="tm-hero">
        <div class="tm-hero__shape tm-hero__shape--one"></div>
        <div class="tm-hero__shape tm-hero__shape--two"></div>
        <div class="tm-container tm-hero__grid">
            <div class="tm-hero__copy" data-tm-reveal>
                <span class="tm-eyebrow"><i></i> DIGITAL GROWTH <b>•</b> MUMBAI</span>
                <h1>Digital marketing that <span>moves your business forward.</span></h1>
                <p>Trivo brings strategy, creativity, and technology together to help businesses build a stronger online presence, reach the right audience, and grow with purpose.</p>
                <div class="tm-hero__actions">
                    <a class="tm-btn tm-btn--blue" href="/contact">Book a consultation <span>↗</span></a>
                    <a class="tm-btn tm-btn--outline" href="#tm-services">Explore services <span>↓</span></a>
                </div>
                <div class="tm-hero__rating">
                    <span class="tm-google-g">G</span>
                    <span><strong>4.8/5 Google Rating</strong><small>Trusted by businesses looking to grow</small></span>
                </div>
            </div>

            <div class="tm-hero-art" data-tm-reveal aria-label="Digital marketing campaign performance illustration">
                <div class="tm-hero-art__halo"></div>
                <div class="tm-social-bubble tm-social-bubble--instagram">◎</div>
                <div class="tm-social-bubble tm-social-bubble--facebook">f</div>
                <div class="tm-social-bubble tm-social-bubble--linkedin">in</div>
                <div class="tm-social-bubble tm-social-bubble--google">G</div>
                <div class="tm-laptop">
                    <div class="tm-laptop__screen">
                        <div class="tm-laptop__bar"><span></span><span></span><span></span><b>CAMPAIGN PERFORMANCE</b></div>
                        <div class="tm-laptop__content">
                            <div class="tm-chart-head"><span>Campaign overview</span><b>↗ Live view</b></div>
                            <div class="tm-chart-number">Growing <span>visibility</span></div>
                            <svg class="tm-chart" viewBox="0 0 440 170" role="img" aria-label="Illustrative rising campaign performance chart">
                                <defs><linearGradient id="tmChartFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#367df2" stop-opacity=".3"/><stop offset="1" stop-color="#367df2" stop-opacity="0"/></linearGradient></defs>
                                <path class="tm-chart__area" d="M0 140 C38 130 45 110 83 118 S130 85 165 100 S212 60 245 77 S295 45 325 58 S380 22 440 10 L440 170 L0 170Z"/>
                                <path class="tm-chart__line" d="M0 140 C38 130 45 110 83 118 S130 85 165 100 S212 60 245 77 S295 45 325 58 S380 22 440 10"/>
                                <circle cx="440" cy="10" r="6"/>
                            </svg>
                            <div class="tm-chart-foot"><span>Reach</span><span>Engagement</span><span>Conversions</span></div>
                        </div>
                    </div>
                    <div class="tm-laptop__base"></div>
                </div>
                <div class="tm-float tm-float--ppc"><span>↗</span><div><small>Paid campaigns</small><strong>Smarter reach</strong></div></div>
                <div class="tm-float tm-float--seo"><span>⌕</span><div><small>Organic search</small><strong>Better visibility</strong></div></div>
                <div class="tm-float tm-float--growth"><b>✦</b><div><small>One connected plan</small><strong>Built for growth</strong></div></div>
                <div class="tm-art-dots"></div>
            </div>
        </div>
        <div class="tm-container tm-hero__bottom"><span>STRATEGY</span><i></i><span>CREATIVITY</span><i></i><span>PERFORMANCE</span></div>
    </section>

    <section class="tm-clients" aria-label="Clients we work with">
        <div class="tm-container">
            <div class="tm-clients__heading"><span>TRUSTED BY TEAMS BUILDING WHAT'S NEXT</span><b>Clients we work with</b></div>
            <div class="tm-logo-marquee">
                <div class="tm-logo-track">
                    <img src="/wp-content/uploads/2026/03/Sanjari-2.png" alt="Sanjari" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Polla-Tech.png" alt="Polla Tech" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Al-Bushra.png" alt="Al Bushra" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Mumbai-Darshan.png" alt="Mumbai Darshan" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Stock-Sovet.png" alt="Stock Sovet" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Stop-Over.png" alt="Stop Over" loading="lazy">
                </div>
                <div class="tm-logo-track" aria-hidden="true">
                    <img src="/wp-content/uploads/2026/03/Sanjari-2.png" alt="" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Polla-Tech.png" alt="" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Al-Bushra.png" alt="" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Mumbai-Darshan.png" alt="" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Stock-Sovet.png" alt="" loading="lazy">
                    <img src="/wp-content/uploads/2026/03/Stop-Over.png" alt="" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section class="tm-intro tm-section">
        <div class="tm-container tm-intro__grid">
            <div data-tm-reveal><span class="tm-kicker">YOUR GROWTH PARTNER</span><h2>More than marketing.<br><span>A partner in progress.</span></h2></div>
            <div data-tm-reveal><p>We’re not just here to run campaigns. We work alongside your business to understand your goals, connect with your audience, and create a digital strategy that makes every channel work harder together.</p><a class="tm-link" href="/about-us">Get to know Trivo <span>↗</span></a></div>
        </div>
        <div class="tm-container tm-proof-grid">
            <article data-tm-reveal><span class="tm-proof-icon">◎</span><h3>Client-focused approach</h3><p>Strategies shaped around your business and objectives.</p></article>
            <article data-tm-reveal><span class="tm-proof-icon">✳</span><h3>Experienced specialists</h3><p>Dedicated expertise across digital marketing disciplines.</p></article>
            <article data-tm-reveal><span class="tm-proof-icon">▥</span><h3>Transparent communication</h3><p>Clear updates and meaningful performance insights.</p></article>
            <article data-tm-reveal><span class="tm-proof-icon">↗</span><h3>Reliable execution</h3><p>Modern tools, timely delivery, and ongoing support.</p></article>
        </div>
    </section>

    <section class="tm-services tm-section" id="tm-services">
        <div class="tm-container">
            <div class="tm-section-heading" data-tm-reveal><span class="tm-kicker">OUR CORE SERVICES</span><h2>One connected strategy.<br><span>Every channel working harder.</span></h2><p>Choose the right mix of digital services to attract attention, build relationships, and turn opportunities into business outcomes.</p></div>
            <div class="tm-service-grid">
                <article class="tm-service tm-service--blue" data-tm-reveal><div class="tm-service__top"><span class="tm-service__icon">⌕</span><small>01 / PAID MEDIA</small></div><h3>Paid Search Marketing (PPC)</h3><p>Get in front of people actively searching for your products and services with focused, measurable ad campaigns.</p><a href="/paid-search-marketing">Explore PPC services <span>↗</span></a><div class="tm-service__orb"></div></article>
                <article class="tm-service tm-service--violet" data-tm-reveal><div class="tm-service__top"><span class="tm-service__icon">▣</span><small>02 / SOCIAL</small></div><h3>Social Media Marketing</h3><p>Build brand awareness, engage your audience, and develop a consistent presence across social platforms.</p><a href="/social-media-marketing">Explore social media <span>↗</span></a><div class="tm-service__orb"></div></article>
                <article class="tm-service tm-service--mint" data-tm-reveal><div class="tm-service__top"><span class="tm-service__icon">◎</span><small>03 / ORGANIC</small></div><h3>Search Engine Optimization</h3><p>Improve search visibility with stronger technical foundations, useful content, and a focused SEO strategy.</p><a href="/search-engine-optimization">Explore SEO services <span>↗</span></a><div class="tm-service__orb"></div></article>
                <article class="tm-service tm-service--amber" data-tm-reveal><div class="tm-service__top"><span class="tm-service__icon">✉</span><small>04 / RETENTION</small></div><h3>Email Marketing</h3><p>Stay connected with your audience through relevant communication and thoughtful campaign planning.</p><a href="/email-marketing">Explore email marketing <span>↗</span></a><div class="tm-service__orb"></div></article>
                <article class="tm-service tm-service--rose" data-tm-reveal><div class="tm-service__top"><span class="tm-service__icon">▧</span><small>05 / COMMERCE</small></div><h3>Google & Amazon Shopping</h3><p>Support product discovery and shopping performance across major commerce platforms.</p><a href="/google-shopping">Explore shopping services <span>↗</span></a><div class="tm-service__orb"></div></article>
                <article class="tm-service tm-service--slate" data-tm-reveal><div class="tm-service__top"><span class="tm-service__icon">✎</span><small>06 / EXPERIENCE</small></div><h3>Design & Conversion Optimisation</h3><p>Make digital experiences clearer and more effective with creative design and conversion-focused improvements.</p><a href="/graphic-design">Explore creative services <span>↗</span></a><div class="tm-service__orb"></div></article>
            </div>
        </div>
    </section>

    <section class="tm-tools tm-section">
        <div class="tm-container tm-tools__inner">
            <div><span class="tm-kicker">THE RIGHT TOOLKIT</span><h2>Tools & platforms<br><span>we work with.</span></h2><p>We use industry-standard platforms to research, execute, and measure digital marketing performance.</p></div>
            <div class="tm-tool-logos">
                <figure><img src="/wp-content/uploads/2026/03/Scre-Logo.png" alt="Screaming Frog" loading="lazy"></figure>
                <figure><img src="/wp-content/uploads/2026/03/Google-key-pla.png" alt="Google Keyword Planner" loading="lazy"></figure>
                <figure><img src="/wp-content/uploads/2026/03/Google-page-s.png" alt="Google PageSpeed" loading="lazy"></figure>
                <figure><img src="/wp-content/uploads/2026/03/Google-Trends.png" alt="Google Trends" loading="lazy"></figure>
                <figure><img src="/wp-content/uploads/2026/03/Gramarly.png" alt="Grammarly" loading="lazy"></figure>
                <figure><img src="/wp-content/uploads/2026/03/Semrush.png" alt="Semrush" loading="lazy"></figure>
            </div>
        </div>
    </section>

    <section class="tm-benefits tm-section">
        <div class="tm-container">
            <div class="tm-section-heading" data-tm-reveal><span class="tm-kicker">WHY CHOOSE TRIVO</span><h2>A digital marketing partner<br><span>for your next stage of growth.</span></h2></div>
            <div class="tm-benefit-grid">
                <article data-tm-reveal><b>01</b><span>↗</span><h3>Global reach</h3><p>Connect with relevant audiences across locations and markets.</p></article>
                <article data-tm-reveal><b>02</b><span>₹</span><h3>Cost-conscious growth</h3><p>Make considered decisions about where and how your budget is used.</p></article>
                <article data-tm-reveal><b>03</b><span>✳</span><h3>Personalised communication</h3><p>Shape messages around your audience’s interests and needs.</p></article>
                <article data-tm-reveal><b>04</b><span>◎</span><h3>Stronger brand presence</h3><p>Build recognition through consistent, connected digital activity.</p></article>
                <article data-tm-reveal><b>05</b><span>♡</span><h3>Customer engagement</h3><p>Create useful interactions that help relationships grow.</p></article>
                <article data-tm-reveal><b>06</b><span>▥</span><h3>Data-led decisions</h3><p>Use performance insights to guide testing and optimisation.</p></article>
                <article data-tm-reveal><b>07</b><span>⌁</span><h3>Scalable campaigns</h3><p>Adapt your marketing as your priorities and business evolve.</p></article>
            </div>
        </div>
    </section>

    <section class="tm-industries tm-section">
        <div class="tm-container">
            <div class="tm-section-heading" data-tm-reveal><span class="tm-kicker">INDUSTRIES WE SUPPORT</span><h2>Different businesses.<br><span>One thoughtful approach.</span></h2><p>We adapt the strategy to your market, audience, and business model instead of forcing every brand into the same template.</p></div>
            <div class="tm-industry-grid">
                <div data-tm-reveal><span>⌘</span>Information technology</div><div data-tm-reveal><span>▣</span>E-commerce & online retail</div>
                <div data-tm-reveal><span>▤</span>Education & e-learning</div><div data-tm-reveal><span>✚</span>Healthcare & pharmaceuticals</div>
                <div data-tm-reveal><span>✈</span>Travel & tourism</div><div data-tm-reveal><span>✦</span>Media & entertainment</div>
                <div data-tm-reveal><span>⌂</span>Hospitality & food services</div><div data-tm-reveal><span>◇</span>Hajj & Umrah services</div>
            </div>
        </div>
    </section>

    <section class="tm-process tm-section">
        <div class="tm-container">
            <div class="tm-section-heading" data-tm-reveal><span class="tm-kicker">HOW WE WORK</span><h2>A simple, results-driven <span>process.</span></h2><p>Every move is guided by your objectives, audience, and the opportunities we uncover together.</p></div>
            <div class="tm-process-grid">
                <article data-tm-reveal><span class="tm-process__num">01</span><i>⌕</i><h3>Research & discovery</h3><p>Understand your business, audience, market, competitors, and goals.</p></article>
                <article data-tm-reveal><span class="tm-process__num">02</span><i>✎</i><h3>Strategy & planning</h3><p>Choose the right channels, define priorities, and shape the campaign plan.</p></article>
                <article data-tm-reveal><span class="tm-process__num">03</span><i>↗</i><h3>Execution & promotion</h3><p>Launch focused campaigns and publish content where your audience spends time.</p></article>
                <article data-tm-reveal><span class="tm-process__num">04</span><i>▥</i><h3>Analysis & optimisation</h3><p>Review performance, learn from the data, and continuously improve.</p></article>
            </div>
        </div>
    </section>

    <section class="tm-why tm-section">
        <div class="tm-container tm-why__grid">
            <div data-tm-reveal><span class="tm-kicker">BUILT AROUND YOUR BUSINESS</span><h2>Why businesses choose <span>Trivo.</span></h2><p>Our approach combines clear goals, creative thinking, and practical execution. We shape each digital strategy around the people you want to reach and the outcomes your business wants to achieve.</p></div>
            <div class="tm-why-list" data-tm-reveal>
                <div><span>✓</span>Client-focused approach</div><div><span>✓</span>Experienced digital specialists</div><div><span>✓</span>Transparent communication</div><div><span>✓</span>Modern tools & techniques</div><div><span>✓</span>Timely execution</div><div><span>✓</span>Reliable support</div>
            </div>
        </div>
    </section>

    <section class="tm-faq tm-section">
        <div class="tm-container tm-faq__grid">
            <div data-tm-reveal><span class="tm-kicker">GOOD QUESTIONS</span><h2>Frequently asked <span>questions.</span></h2><p>Some useful starting points for businesses considering digital marketing.</p><div class="tm-faq-art" aria-hidden="true"><span>?</span><i>✦</i><b>···</b></div></div>
            <div class="tm-accordion" data-tm-reveal>
                <details open><summary>Can digital marketing increase online sales?<span>+</span></summary><p>Digital marketing can help attract relevant audiences, improve brand visibility, and create more opportunities for enquiries and purchases. Outcomes depend on the offer, audience, channels, and quality of execution.</p></details>
                <details><summary>What is the difference between B2B and B2C marketing?<span>+</span></summary><p>B2B marketing often focuses on longer decision cycles and building trust with useful information. B2C marketing may support faster purchase decisions through clear offers, relevant messaging, and timely engagement.</p></details>
                <details><summary>How can digital marketing help my business?<span>+</span></summary><p>It can help your business reach specific audiences, strengthen brand recognition, generate enquiries, and measure how campaigns are performing across digital channels.</p></details>
                <details><summary>Is it worth hiring a digital marketing agency?<span>+</span></summary><p>An agency can bring specialist skills, tools, and structured campaign management to your marketing. The right partnership depends on your goals, internal resources, and the work you need support with.</p></details>
                <details><summary>What services can a digital marketing agency offer?<span>+</span></summary><p>Services may include search engine optimisation, paid advertising, social media marketing, content planning, email marketing, local search optimisation, design, and conversion optimisation.</p></details>
            </div>
        </div>
    </section>

    <section class="tm-audit" id="tm-audit">
        <div class="tm-container tm-audit__panel">
            <div class="tm-audit__visual">
                <img src="/wp-content/uploads/2026/01/digital-marketing-agency-1.png" alt="Digital marketing strategy illustration" loading="lazy">
                <span class="tm-audit__location">MUMBAI <b>•</b> INDIA</span>
            </div>
            <div class="tm-audit__copy"><span class="tm-kicker">YOUR NEXT STEP STARTS HERE</span><h2>Get a free digital marketing <span>audit.</span></h2><p>Share your details and let’s explore how your website, campaigns, and digital strategy can work harder for your business.</p><ul><li>Website and visibility review</li><li>Growth opportunities</li><li>Practical next steps</li></ul></div>
            <form class="tm-audit-form" data-lead-form method="POST" action="{{ route('enquiries.store') }}">
                @csrf
                <input type="hidden" name="form" value="audit">
                @include('partials.enquiry-errors', ['formKey' => 'audit'])
                <div class="tm-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <h3>Request your free audit</h3>
                <label class="tm-sr-only" for="tm-audit-name">Your name</label><input id="tm-audit-name" name="name" type="text" placeholder="Your name" autocomplete="name" maxlength="150" required>
                <label class="tm-sr-only" for="tm-audit-email">Email address</label><input id="tm-audit-email" name="email" type="email" placeholder="Email address" autocomplete="email" maxlength="254" required>
                <label class="tm-sr-only" for="tm-audit-phone">Phone number</label><input id="tm-audit-phone" name="phone" type="tel" placeholder="Phone number" autocomplete="tel" maxlength="50" required>
                <label class="tm-sr-only" for="tm-audit-company">Company name</label><input id="tm-audit-company" name="company" type="text" placeholder="Company name (optional)" autocomplete="organization" maxlength="255">
                <label class="tm-sr-only" for="tm-audit-message">How can we help?</label><textarea id="tm-audit-message" name="message" rows="3" placeholder="How can we help?"></textarea>
                <button class="tm-btn tm-btn--navy" type="submit">Request my free audit <span>↗</span></button>
                <small>We’ll contact you about your enquiry.</small>
            </form>
        </div>
    </section>
</main>

<script nonce="{{ request()->attributes->get('csp_nonce') }}">
(() => {
    const page = document.querySelector('.trivo-mumbai-page');
    if (!page || page.dataset.tmReady) return;
    page.dataset.tmReady = '1';
    const revealItems = page.querySelectorAll('[data-tm-reveal]');
    if (!('IntersectionObserver' in window)) {
        revealItems.forEach(el => el.classList.add('tm-visible'));
        return;
    }
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('tm-visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
    revealItems.forEach(el => observer.observe(el));
})();
</script>
@endsection
