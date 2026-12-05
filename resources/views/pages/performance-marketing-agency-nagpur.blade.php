@extends('layouts.public')

@section('title', $record->seo_title ?: $record->title.' | Trivo')
@section('description', $record->seo_description ?: '')
@section('canonical', $record->canonical_url ?: request()->url())
@section('robots', $record->robots ?: config('seo.default_robots'))

@section('content')
<article class="trivo-performance-page">
    <section class="pm-hero">
        <div class="pm-shell pm-hero__grid">
            <div class="pm-hero__copy">
                <span class="pm-kicker"><i></i> PERFORMANCE MARKETING · NAGPUR</span>
                <h1>Turn every marketing rupee into <em>measurable growth.</em></h1>
                <p>Scale smarter with performance campaigns built around the outcomes that matter — quality leads, stronger conversions and better return on ad spend.</p>
                <div class="pm-hero__actions">
                    <a class="pm-button" href="#pm-contact">Discuss your growth goals <span>↗</span></a>
                    <a class="pm-link" href="#pm-services">Explore our services <span>↓</span></a>
                </div>
                <div class="pm-hero__trust">
                    <div class="pm-stars" aria-label="Five stars">★★★★★</div>
                    <div><strong>Performance with purpose</strong><small>Strategy · Execution · Optimisation</small></div>
                </div>
            </div>
            <div class="pm-hero__visual" aria-label="Performance marketing analytics dashboard illustration">
                <div class="pm-visual-ring pm-visual-ring--one"></div>
                <div class="pm-visual-ring pm-visual-ring--two"></div>
                <div class="pm-dashboard">
                    <div class="pm-dashboard__top"><span class="pm-mini-logo">trivo<span>.</span></span><span class="pm-live"><i></i> LIVE CAMPAIGN</span></div>
                    <div class="pm-dashboard__title"><div><small>Campaign performance</small><strong>Growth overview</strong></div><span>Last 30 days⌄</span></div>
                    <div class="pm-dashboard__stats">
                        <div><small>Conversions</small><b>2,486</b><em>↗ 24.8%</em></div>
                        <div><small>ROAS</small><b>4.8x</b><em>↗ 18.2%</em></div>
                    </div>
                    <div class="pm-chart">
                        <div class="pm-chart__labels"><span>Performance</span><span>+24.8%</span></div>
                        <svg viewBox="0 0 440 150" role="img" aria-label="Upward performance trend"><defs><linearGradient id="pm-area" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="currentColor" stop-opacity=".22"/><stop offset="1" stop-color="currentColor" stop-opacity="0"/></linearGradient></defs><path d="M5 125 C42 112 55 92 91 103 S143 76 177 84 S225 50 260 66 S315 35 348 47 S395 12 435 8 L435 150 L5 150Z" fill="url(#pm-area)"/><path d="M5 125 C42 112 55 92 91 103 S143 76 177 84 S225 50 260 66 S315 35 348 47 S395 12 435 8" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>
                    </div>
                    <div class="pm-dashboard__bottom"><span>● Google Ads</span><span>● Meta Ads</span><span>● Analytics</span></div>
                </div>
                <div class="pm-float pm-float--top"><span>↗</span><div><b>Cost per lead</b><small>Optimised over time</small></div></div>
                <div class="pm-float pm-float--bottom"><span>◎</span><div><b>More qualified leads</b><small>Campaigns built to convert</small></div></div>
            </div>
        </div>
        <div class="pm-hero__foot"><div class="pm-shell"><span>DATA-LED STRATEGY</span><span>MEASURABLE OUTCOMES</span><span>CONTINUOUS OPTIMISATION</span></div></div>
    </section>

    <section class="pm-intro pm-section">
        <div class="pm-shell pm-intro__grid">
            <div class="pm-intro__visual">
                <img src="/wp-content/uploads/2026/03/performance-marketing-abstract-concept-vector-illustration_107173-20393.avif" alt="Performance marketing analytics and campaign illustration" loading="lazy">
                <div class="pm-image-caption"><b>01</b><span>Every campaign has a purpose.<br><strong>Every result has a measure.</strong></span></div>
            </div>
            <div class="pm-copy">
                <span class="pm-kicker">SCALE SMARTER WITH TRIVO</span>
                <h2>Marketing focused on <em>what moves business forward.</em></h2>
                <p>In a digital-first market, visibility is only the beginning. Performance marketing connects your investment to actions such as clicks, leads, sales and enquiries — so you can understand what is working and where to improve.</p>
                <p>At Trivo, we combine audience research, channel strategy, creative execution and ongoing optimisation to help businesses in Nagpur and beyond grow with confidence.</p>
                <a class="pm-inline-link" href="#pm-contact">Talk to our performance team <span>↗</span></a>
            </div>
        </div>
    </section>

    <section class="pm-definition pm-section">
        <div class="pm-shell pm-definition__grid">
            <div><span class="pm-kicker">THE PERFORMANCE APPROACH</span><h2>What is <em>performance marketing?</em></h2><p>It is a measurable form of digital marketing where campaigns are planned and optimised around specific actions — such as a click, lead, purchase or app install.</p></div>
            <div class="pm-channel-list">
                <div><span>01</span><strong>Google Search & PPC Ads</strong><b>↗</b></div>
                <div><span>02</span><strong>Social Media Advertising</strong><b>↗</b></div>
                <div><span>03</span><strong>Display & Remarketing</strong><b>↗</b></div>
                <div><span>04</span><strong>Affiliate & Influencer Marketing</strong><b>↗</b></div>
                <div><span>05</span><strong>Conversion Rate Optimisation</strong><b>↗</b></div>
            </div>
        </div>
    </section>

    <section class="pm-proof">
        <div class="pm-shell pm-proof__inner">
            <div><span class="pm-kicker">CLIENT TRUST & RESULTS</span><h2>Built around <em>accountability.</em></h2></div>
            <div class="pm-proof__metrics">
                <div><b>798<span>+</span></b><small>Client reviews</small></div>
                <div><b>86<span>+</span></b><small>Clients</small></div>
                <div><b>4.9</b><small>Clutch rating</small></div>
            </div>
        </div>
    </section>

    <section class="pm-benefits pm-section">
        <div class="pm-shell">
            <div class="pm-heading">
                <span class="pm-kicker">WHY PARTNER WITH TRIVO</span>
                <h2>A smarter way to <em>grow with data.</em></h2>
                <p>Local understanding, practical strategy and transparent measurement — connected to the outcomes your business needs.</p>
            </div>
            <div class="pm-benefit-grid">
                @foreach ([
                    ['01','Local expertise, national reach','Campaigns informed by regional customer behaviour, market context and wider growth opportunities.'],
                    ['02','Data-driven decisions','We use campaign insights to guide targeting, creative choices, budget allocation and optimisation.'],
                    ['03','Transparent reporting','Understand impressions, clicks, conversions, cost per acquisition and the value your campaigns deliver.'],
                    ['04','Custom strategies','A plan shaped around your goals, audience, industry, budget and stage of growth.'],
                    ['05','Full-funnel execution','Connect paid search, social ads, landing pages, lead nurturing and remarketing.']
                ] as [$number,$title,$description])
                    <article class="pm-benefit-card"><span>{{ $number }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div><b>↗</b></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pm-services pm-section" id="pm-services">
        <div class="pm-shell">
            <div class="pm-heading pm-heading--split">
                <div><span class="pm-kicker">WHAT WE DO</span><h2>Performance services<br><em>built to deliver.</em></h2></div>
                <p>From the first click to the final conversion, we connect the right channels, creative and measurement to your business objectives.</p>
            </div>
            <div class="pm-service-list">
                <article class="pm-service"><div class="pm-service__number">01</div><div class="pm-service__copy"><h3>Google Ads & PPC campaigns</h3><p>Reach high-intent customers with carefully managed Search, Display, Shopping, Local and App campaigns. We focus on relevant traffic, efficient spend and meaningful conversions.</p><a href="/paid-search-marketing">Explore paid search <span>↗</span></a></div><img src="/wp-content/uploads/2026/03/13744794_Mar-Business_2-scaled.jpg" alt="Paid search campaign planning" loading="lazy"></article>
                <article class="pm-service"><div class="pm-service__number">02</div><div class="pm-service__copy"><h3>Social media advertising</h3><p>Build awareness and generate demand with audience-led campaigns across Facebook, Instagram, LinkedIn and other relevant platforms.</p><a href="/social-media-marketing">Explore social media marketing <span>↗</span></a></div><div class="pm-service__visual pm-service__visual--social"><span>◎</span><b>Reach the right audience.</b><small>Creative · Targeting · Testing</small></div></article>
                <article class="pm-service"><div class="pm-service__number">03</div><div class="pm-service__copy"><h3>Conversion rate optimisation</h3><p>Make more of the traffic you already have. We identify friction in the customer journey and improve landing pages, forms and key conversion paths.</p><a href="/rate-optimization">Explore conversion optimisation <span>↗</span></a></div><img src="/wp-content/uploads/2026/03/12953772_Jan-Business_report_1-scaled.jpg" alt="Conversion rate optimisation report" loading="lazy"></article>
                <article class="pm-service"><div class="pm-service__number">04</div><div class="pm-service__copy"><h3>Remarketing campaigns</h3><p>Reconnect with people who have already shown interest in your products or services through relevant, timely campaigns that encourage the next step.</p><a href="#pm-contact">Discuss remarketing <span>↗</span></a></div><img src="/wp-content/uploads/2026/03/remarketing-flat-modern-design-illustration_566886-530.jpg" alt="Remarketing campaign illustration" loading="lazy"></article>
                <article class="pm-service"><div class="pm-service__number">05</div><div class="pm-service__copy"><h3>Affiliate & influencer marketing</h3><p>Extend your reach through relevant partners and creators whose audiences align with your brand and business goals.</p><a href="#pm-contact">Explore partnership campaigns <span>↗</span></a></div><img src="/wp-content/uploads/2026/03/vector-illustration-promotion-post-social-networks_292610-3-1024x1024.jpg" alt="Social media creator promotion" loading="lazy"></article>
            </div>
        </div>
    </section>

    <section class="pm-industries pm-section">
        <div class="pm-shell">
            <div class="pm-heading"><span class="pm-kicker">INDUSTRIES WE SUPPORT</span><h2>Strategies shaped for <em>your sector.</em></h2><p>We tailor campaign strategy to the audience, buying journey and business model of each industry.</p></div>
            <div class="pm-industry-grid">
                @foreach ([
                    ['Real Estate & Builders','Real-Estate-builders.png'],['eCommerce & Retail','eCommerce-Retail.png'],
                    ['Education & EdTech','Education-EdTech.png'],['Healthcare & Clinics','Healthcare-Clinics.png'],
                    ['Travel & Tourism','Travel-Tourism.png'],['SaaS & IT Services','SaaS-IT-Services.png'],
                    ['Fitness & Gyms','Fitness-Gyms.png'],['Restaurants & Cloud Kitchens','Restaurants-Cloud-Kitchens.png']
                ] as [$industry,$image])
                    <article class="pm-industry"><img src="{{ asset('wp-content/uploads/2026/03/'.$image) }}" alt="" loading="lazy"><div><h3>{{ $industry }}</h3><span>Campaigns with purpose ↗</span></div></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pm-process pm-section">
        <div class="pm-shell">
            <div class="pm-heading pm-heading--center"><span class="pm-kicker">OUR PERFORMANCE PROCESS</span><h2>From first brief to <em>better outcomes.</em></h2><p>A clear process keeps every campaign connected to your goals and accountable to results.</p></div>
            <div class="pm-steps">
                @foreach ([
                    ['01','Goal setting','Define the outcomes and KPIs that matter — leads, sales, CPL, CPA or ROI.'],
                    ['02','Audience research','Understand customer intent, behaviour, interests and market opportunities.'],
                    ['03','Campaign setup','Select channels, creative, targeting, tracking and budget.'],
                    ['04','Monitoring & optimisation','Review performance and make informed improvements as data comes in.'],
                    ['05','Conversion optimisation','Improve landing pages and customer journeys to increase action.'],
                    ['06','Transparent reporting','Share clear insights and use regular reviews to plan the next stage.']
                ] as [$number,$title,$description])
                    <article class="pm-step"><span>{{ $number }}</span><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pm-tools pm-section">
        <div class="pm-shell pm-tools__grid">
            <div class="pm-heading"><span class="pm-kicker">OUR STACK</span><h2>Tools for smarter <em>marketing decisions.</em></h2><p>We work with trusted advertising, analytics, automation and optimisation platforms to plan and measure performance.</p></div>
            <div class="pm-tool-grid">
                @foreach ([
                    ['Google-Ads-Manager.png','Google Ads Manager'],['Meta-Business-Suite.png','Meta Business Suite'],
                    ['SEMRush-Ahrefs.png','Semrush & Ahrefs'],['Zapier-CRM-Integrations.png','Zapier & CRM Integrations'],
                    ['HubSpot-Mailchimp.png','HubSpot & Mailchimp'],['Hotjar-VWO.png','Hotjar & VWO'],
                    ['Google-Tag-Manager-Analytics-4.png','Google Tag Manager & Analytics 4']
                ] as [$image,$name])
                    <div class="pm-tool"><img src="{{ asset('wp-content/uploads/2026/03/'.$image) }}" alt="{{ $name }}" loading="lazy"><span>{{ $name }}</span></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pm-cta service-bottom-cta">
        <div class="pm-shell pm-cta__inner"><div><span class="pm-kicker">LET’S MAKE YOUR NEXT MOVE COUNT</span><h2>Ready to grow with a <em>results-driven partner?</em></h2><p>Whether you want better-quality leads, a more efficient acquisition cost or stronger online sales, let’s build a performance plan around your goals.</p></div><a class="pm-button pm-button--light" href="#pm-contact">Start a conversation <span>↗</span></a></div>
    </section>

    <section class="pm-faq pm-section">
        <div class="pm-shell pm-faq__grid">
            <div class="pm-heading"><span class="pm-kicker">GOOD TO KNOW</span><h2>Frequently asked <em>questions.</em></h2><p>Learn more about performance marketing and how we work with businesses in Nagpur.</p></div>
            <div class="pm-faq-list">
                @foreach ([
                    ['What makes Trivo a performance marketing partner in Nagpur?','We combine local market understanding with digital campaign expertise, custom strategies and transparent reporting focused on measurable business outcomes.'],
                    ['How is performance marketing different from traditional digital marketing?','Performance marketing is planned and measured around specific actions such as leads, clicks or sales. It places a strong emphasis on tracking, optimisation and accountability.'],
                    ['Which industries can benefit from performance marketing?','Many sectors can benefit, including real estate, education, eCommerce, healthcare, travel, SaaS, fitness and hospitality. The strategy depends on your audience and goals.'],
                    ['Do I need a large budget to get started?','Not necessarily. We can plan an initial test around your available budget, learn from the results and scale campaigns when the data supports it.'],
                    ['Can you target campaigns only in Nagpur?','Yes. Campaigns can be geographically focused on Nagpur, expanded across Maharashtra or India, or configured for wider markets depending on your audience.'],
                    ['Which advertising platforms do you manage?','Our channel mix can include Google Ads, Meta Ads, LinkedIn Ads, display and remarketing, alongside relevant WhatsApp and email lead-nurturing workflows.'],
                    ['How long does it take to see results?','Early signals may appear within the first few weeks, but sustainable performance usually requires ongoing testing, learning and optimisation over a longer period.'],
                    ['Do you offer landing page and website optimisation?','Yes. We can help improve landing page structure, content, forms and user journeys, and use testing and analytics to identify opportunities for better conversion.']
                ] as [$question,$answer])
                    <details class="pm-faq-item"><summary>{{ $question }}<span>+</span></summary><p>{{ $answer }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pm-contact pm-section" id="pm-contact">
        <div class="pm-shell pm-contact__grid">
            <div class="pm-contact__copy"><span class="pm-kicker">TALK TO TRIVO</span><h2>Let’s build a campaign that <em>performs.</em></h2><p>Tell us about your business and what you want to achieve. Our team will get in touch to discuss the next steps.</p>
                <div class="pm-contact-detail"><span>PHONE</span><a href="tel:+918806409826">+91 88064 09826</a></div>
                <div class="pm-contact-detail"><span>EMAIL</span><a href="mailto:contact@trivo.in">contact@trivo.in</a></div>
                <div class="pm-contact-detail"><span>LOCATION</span><p>Kalmana, Nagpur, Maharashtra 440035</p><a class="pm-map-link" href="https://www.google.com/maps/search/?api=1&query=Trivo%20Best%20Online%20Marketing%20Agency%205565%2BMGV%20plot%20114%20Kalmana%20Nagpur%20440035" target="_blank" rel="noopener noreferrer">View on map ↗</a></div>
            </div>
            <form class="pm-form" data-lead-form method="POST" action="{{ route('enquiries.store') }}" aria-label="Contact Trivo about performance marketing">
                @csrf
                <input type="hidden" name="form" value="contact">
                @include('partials.enquiry-errors', ['formKey' => 'contact'])
                <div class="pm-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <h3>Tell us about your goals</h3>
                <label for="pm-name">Name</label><input id="pm-name" name="name" placeholder="Your name" autocomplete="name" maxlength="150" required>
                <label for="pm-email">Email</label><input id="pm-email" type="email" name="email" placeholder="you@company.com" autocomplete="email" maxlength="254" required>
                <label for="pm-company">Company name <small>(optional)</small></label><input id="pm-company" name="company" placeholder="Your company" autocomplete="organization" maxlength="255">
                <label for="pm-phone">Phone number</label><input id="pm-phone" type="tel" name="phone" placeholder="+91" autocomplete="tel" maxlength="50" required>
                <label for="pm-message">What can we help you with?</label><textarea id="pm-message" name="message" placeholder="Tell us about your marketing goals..." rows="4" maxlength="10000" required></textarea>
                <button class="pm-button" type="submit">Get in touch <span>↗</span></button>
            </form>
        </div>
    </section>
</article>
@endsection
