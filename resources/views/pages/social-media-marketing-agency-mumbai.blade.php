@extends('layouts.public')

@section('title', $record->seo_title ?: $record->title.' | Trivo')
@section('description', $record->seo_description ?: '')
@section('canonical', $record->canonical_url ?: request()->url())
@section('robots', $record->robots ?: config('seo.default_robots'))

@section('content')
<article class="trivo-social-page service-page service-page--social-media-mumbai">
    <section class="sm-hero" aria-labelledby="sm-hero-title">
        <div class="sm-shell sm-hero__grid">
            <div class="sm-hero__copy">
                <span class="sm-eyebrow"><span class="sm-eyebrow__dot"></span> SOCIAL MEDIA MARKETING · MUMBAI</span>
                <h1 id="sm-hero-title">Make your brand <span>impossible to scroll past.</span></h1>
                <p>Build a stronger social presence with thoughtful content, smart campaigns and meaningful conversations that turn attention into business growth.</p>
                <div class="sm-hero__actions">
                    <a class="sm-button" href="#social-media-audit">Get a Free Social Media Consultation <span aria-hidden="true">↗</span></a>
                    <a class="sm-text-link" href="#sm-services">Explore our approach <span aria-hidden="true">↓</span></a>
                </div>
                <div class="sm-hero__proof">
                    <div class="sm-proof-stars" aria-label="Five star rating">★★★★★</div>
                    <div><strong>4.8/5 Google rating</strong><small>Trusted by businesses across industries</small></div>
                </div>
            </div>
            <div class="sm-hero__visual" aria-label="Social media campaign illustration">
                <div class="sm-orbit sm-orbit--one"></div><div class="sm-orbit sm-orbit--two"></div>
                <div class="sm-social-board">
                    <div class="sm-board-top"><span class="sm-board-mark">trivo<span>.</span></span><span class="sm-board-menu">•••</span></div>
                    <div class="sm-board-heading"><span>Campaign overview</span><b>↗ +28.6%</b></div>
                    <div class="sm-board-metrics"><div><small>Engagement</small><strong>8.42%</strong></div><div><small>Reach</small><strong>246K</strong></div></div>
                    <div class="sm-chart"><div class="sm-chart__bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><svg viewBox="0 0 420 120" role="img" aria-label="Rising campaign performance chart"><path d="M5 98 C45 90 55 75 90 82 S145 58 175 66 S225 25 260 42 S315 22 345 29 S390 8 415 5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/><path d="M5 98 C45 90 55 75 90 82 S145 58 175 66 S225 25 260 42 S315 22 345 29 S390 8 415 5 L415 120 L5 120Z" fill="currentColor" opacity=".08"/></svg></div>
                    <div class="sm-board-foot"><span>● Instagram</span><span>● Facebook</span><span>● LinkedIn</span></div>
                </div>
                <div class="sm-float-card sm-float-card--engage"><span class="sm-float-icon">♡</span><div><strong>Engagement up</strong><small>More meaningful interactions</small></div><b>+32%</b></div>
                <div class="sm-float-card sm-float-card--reach"><span class="sm-float-icon">↗</span><div><strong>Audience reach</strong><small>Growing every week</small></div></div>
                <span class="sm-hero__spark sm-hero__spark--a">✳</span><span class="sm-hero__spark sm-hero__spark--b">✦</span>
            </div>
        </div>
    </section>

    <section class="sm-clients" aria-labelledby="sm-clients-title">
        <div class="sm-shell">
            <p id="sm-clients-title" class="sm-section-kicker">TRUSTED BY BUSINESSES ACROSS INDUSTRIES</p>
            <div class="sm-logo-track">
                @foreach ([
                    ['Sanjari-2.png','Sanjari'],['Polla-Tech.png','Polla Tech'],['Al-Bushra.png','Al Bushra'],
                    ['Mumbai-Darshan.png','Mumbai Darshan'],['Stock-Sovet.png','Stock Sovet'],['Stop-Over.png','Stop Over'],
                    ['Quba-Dates.png','Quba Dates'],['Medikash.png','Medikash'],['MYVN.png','MYVN'],
                    ['Al-Arafat.png','Al-Arafat'],['Al-Rida.png','Al-Rida'],['Gulshan-Tours.png','Gulshan Tours']
                ] as [$logo, $name])
                    <div class="sm-logo"><img src="{{ asset('wp-content/uploads/2026/03/'.$logo) }}" alt="{{ $name }}" loading="lazy"></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sm-intro sm-section" id="sm-services">
        <div class="sm-shell sm-intro__grid">
            <div class="sm-intro__media">
                <img src="/wp-content/uploads/2026/03/social-media-marketing-design-concept-with-people-smartphone-flat-illustration_559317-1986.png" alt="Social media marketing strategy and content creation" loading="lazy">
                <div class="sm-media-note"><span>✦</span><div><strong>Strategy meets creativity</strong><small>Built around your audience</small></div></div>
            </div>
            <div class="sm-copy">
                <span class="sm-eyebrow">A SOCIAL-FIRST GROWTH PARTNER</span>
                <h2>Social media that builds <span>real connections.</span></h2>
                <p>People follow brands that feel relevant, consistent and human. We bring strategy and creativity together to help your business show up with purpose across the platforms your audience uses every day.</p>
                <p>From audience research and content planning to paid campaigns and performance reviews, every activity is connected to a clear business objective.</p>
                <a class="sm-inline-link" href="#social-media-audit">Let’s plan your social growth <span>→</span></a>
            </div>
        </div>
    </section>

    <section class="sm-stats-band">
        <div class="sm-shell sm-stats-grid">
            <div><strong>10<span>+</span></strong><small>Years of industry experience</small></div>
            <div><strong>400<span>+</span></strong><small>Projects delivered</small></div>
            <div><strong>10M<span>+</span></strong><small>Strong client satisfaction record</small></div>
            <div><strong>100<span>%</span></strong><small>Focus on online brand visibility</small></div>
        </div>
    </section>

    <section class="sm-benefits sm-section">
        <div class="sm-shell">
            <div class="sm-section-heading">
                <span class="sm-eyebrow">WHY SOCIAL MATTERS</span>
                <h2>More than likes.<br><span>Meaningful business impact.</span></h2>
                <p>A strong social presence helps your brand earn attention, build trust and create more opportunities to connect with customers.</p>
            </div>
            <div class="sm-benefit-grid">
                @foreach ([
                    ['01','Brand visibility','Show up consistently and make your brand easier to recognise across the platforms your audience visits.','◉'],
                    ['02','Targeted audience reach','Connect with the right people through audience insights, relevant content and focused campaigns.','⌖'],
                    ['03','Stronger engagement','Create two-way conversations that help customers feel heard, valued and connected to your brand.','↗'],
                    ['04','Trust & credibility','Build familiarity through a clear voice, useful content and dependable communication.','✧'],
                    ['05','Cost-effective marketing','Use campaign data to make smarter decisions and focus your budget where it can work harder.','₹'],
                    ['06','Actionable insights','Understand what resonates, learn from performance and continuously improve your strategy.','⌁']
                ] as [$number,$title,$description,$icon])
                    <article class="sm-benefit-card">
                        <div class="sm-benefit-card__top"><span>{{ $number }}</span><b aria-hidden="true">{{ $icon }}</b></div>
                        <h3>{{ $title }}</h3><p>{{ $description }}</p><span class="sm-card-arrow" aria-hidden="true">↗</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sm-process sm-section">
        <div class="sm-shell">
            <div class="sm-section-heading sm-section-heading--center">
                <span class="sm-eyebrow">HOW WE WORK</span>
                <h2>A clear process.<br><span>Consistent progress.</span></h2>
                <p>We turn your goals into a practical social media plan, then keep learning and optimising as your brand grows.</p>
            </div>
            <div class="sm-process-grid">
                @foreach ([
                    ['01','Discovery & account review','We learn about your business, audience, competitors and current social channels.'],
                    ['02','Strategy & account setup','We define platform priorities, content themes, campaign goals and tracking.'],
                    ['03','Campaign planning & execution','We create and publish purposeful content and launch focused campaigns.'],
                    ['04','Scheduling & engagement','We maintain a steady publishing rhythm and respond to audience interactions.'],
                    ['05','Monitoring & optimisation','We review performance, refine the approach and scale what works.']
                ] as [$number,$title,$description])
                    <article class="sm-process-step"><span class="sm-process-step__number">{{ $number }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sm-tools sm-section">
        <div class="sm-shell sm-tools__inner">
            <div class="sm-section-heading">
                <span class="sm-eyebrow">OUR TOOLKIT</span><h2>Tools that turn<br><span>insight into action.</span></h2>
                <p>We use trusted platforms to research, manage and measure marketing activity.</p>
            </div>
            <div class="sm-tools-grid">
                @foreach (['Scre-Logo.png','Google-key-pla.png','Google-page-s.png','Google-Trends.png','Gramarly.png','Semrush.png'] as $tool)
                    <div class="sm-tool"><img src="{{ asset('wp-content/uploads/2026/03/'.$tool) }}" alt="{{ pathinfo($tool, PATHINFO_FILENAME) }}" loading="lazy"></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sm-industries sm-section">
        <div class="sm-shell">
            <div class="sm-section-heading sm-section-heading--center">
                <span class="sm-eyebrow">WHO WE HELP</span><h2>Social strategies for<br><span>different industries.</span></h2>
            </div>
            <div class="sm-industry-grid">
                @foreach (['Information Technology','E-Commerce & Online Retail','Education & E-Learning','Travel & Tourism','Healthcare & Pharmaceuticals','Media & Entertainment','Hospitality & Food Services','Hajj & Umrah Services'] as $industry)
                    <div class="sm-industry"><span>✳</span><strong>{{ $industry }}</strong><i aria-hidden="true">↗</i></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sm-why sm-section">
        <div class="sm-shell sm-why__grid">
            <div class="sm-why__lead"><span class="sm-eyebrow">WHY TRIVO</span><h2>A team that cares about <span>the outcome.</span></h2><p>Good social media marketing is a balance of clear strategy, thoughtful creative and consistent optimisation. We keep the work connected to your goals and make progress easier to understand.</p></div>
            <div class="sm-why__points">
                <div><b>✓</b><span><strong>Client-focused strategy</strong><small>Plans shaped around your business and audience.</small></span></div>
                <div><b>✓</b><span><strong>Skilled, collaborative team</strong><small>Strategy, content and campaign execution working together.</small></span></div>
                <div><b>✓</b><span><strong>Transparent reporting</strong><small>Clear insights into activity and performance.</small></span></div>
                <div><b>✓</b><span><strong>Continuous optimisation</strong><small>Learning from results and improving the next move.</small></span></div>
            </div>
        </div>
    </section>

    <section class="sm-faq sm-section">
        <div class="sm-shell sm-faq__grid">
            <div class="sm-section-heading"><span class="sm-eyebrow">NEED TO KNOW</span><h2>Frequently asked <span>questions.</span></h2><p>Some quick answers about working with a social media marketing agency.</p></div>
            <div class="sm-faq-list">
                @foreach ([
                    ['What’s the difference between an advertisement and a social media post?','Organic posts help build an ongoing relationship with your audience. Paid advertisements let you reach selected audiences with a specific message or objective. A strong strategy can use both.'],
                    ['How often should I post on social media?','The right frequency depends on your audience, platform and content resources. We recommend a consistent schedule that prioritises useful, relevant content over posting just to fill a calendar.'],
                    ['Which social media platforms should my business use?','Choose platforms based on where your audience spends time and how they make decisions. We assess your goals and audience before recommending the right channel mix.'],
                    ['How much does social media marketing cost?','Costs depend on the platforms, content requirements, campaign scope and advertising budget. We shape a plan around your objectives and priorities.'],
                    ['What services does Trivo offer?','Our work can include strategy, account setup, content planning, campaign management, scheduling, community engagement, analytics and ongoing optimisation.'],
                    ['How do you measure social media success?','We align measurement with your goals and review relevant indicators such as reach, engagement, traffic, leads and conversions.']
                ] as [$question,$answer])
                    <details class="sm-faq-item"><summary>{{ $question }}<span aria-hidden="true">+</span></summary><p>{{ $answer }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sm-audit sm-section" id="social-media-audit">
        <div class="sm-shell sm-audit__panel">
            <div class="sm-audit__copy"><span class="sm-eyebrow">100% FREE CONSULTATION</span><h2>Ready to make your social presence <span>work harder?</span></h2><p>Tell us a little about your business. We’ll review your social presence and discuss practical opportunities to improve your visibility and engagement.</p><div class="sm-audit__promise"><span>✓</span> No obligation. Just useful next steps.</div></div>
            <form class="sm-audit-form" data-lead-form action="{{ route('enquiries.store') }}" method="POST">
                @csrf
                <input type="hidden" name="form" value="audit">
                @include('partials.enquiry-errors', ['formKey' => 'audit'])
                <div class="sm-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <h3>Request your free audit</h3>
                <label for="sm-audit-name">Your name</label><input id="sm-audit-name" name="name" placeholder="Enter your name" autocomplete="name" maxlength="150" required>
                <label for="sm-audit-email">Email address</label><input id="sm-audit-email" type="email" name="email" placeholder="you@company.com" autocomplete="email" maxlength="254" required>
                <label for="sm-audit-phone">Phone number</label><input id="sm-audit-phone" type="tel" name="phone" placeholder="+91" autocomplete="tel" maxlength="50" required>
                <label for="sm-audit-company">Company name <span>(optional)</span></label><input id="sm-audit-company" name="company" placeholder="Your business name" maxlength="255">
                <button class="sm-button" type="submit">Request My Free Audit <span aria-hidden="true">↗</span></button>
                <small>By submitting, you agree that Trivo may contact you about your enquiry.</small>
            </form>
        </div>
    </section>
</article>
@endsection
