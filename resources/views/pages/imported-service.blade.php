@extends('layouts.public')

@section('title', $record->seo_title ?: $record->title.' | Trivo')
@section('description', $record->seo_description ?: '')
@section('canonical', $record->canonical_url ?: request()->url())
@section('robots', $record->robots ?: config('seo.default_robots'))

@section('content')
    @if ($record->path === '/email-marketing')
@php
    $campaigns = [
        ['✉', 'Welcome Emails', 'Introduce your brand and build a strong first impression.'],
        ['▤', 'Newsletter Emails', 'Keep your audience engaged with regular updates and insights.'],
        ['♧', 'Promotional Emails', 'Drive sales with offers, discounts, and product campaigns.'],
        ['▤', 'Transactional Emails', 'Send important updates like order confirmations and notifications.'],
        ['◎', 'Re-engagement Emails', 'Win back inactive users and boost customer retention.'],
        ['🛒', 'Abandoned Cart Emails', 'Recover lost sales by reminding customers to complete purchases.'],
        ['▣', 'Event Invitation Emails', 'Promote events and webinars with engaging invitation emails.'],
        ['⬡', 'Product Update Emails', 'Inform customers about new features, launches, and improvements.'],
    ];
    $steps = [['⌕', 'Discover', 'Understand your goals and audience.'], ['◇', 'Design', 'Create compelling, brand-aligned templates.'], ['⚙', 'Automate', 'Set up smart workflows and segmentation.'], ['▥', 'Optimize', 'Track performance and continuously improve results.']];
@endphp
<article class="email-growth">
    <section class="email-growth__hero">
        <div class="email-growth__hero-copy">
            <span class="email-growth__eyebrow">EMAIL MARKETING</span>
            <h1>Turn Emails Into<br>Lasting <em>Customer Growth</em></h1>
            <p>Engage, nurture, and convert your audience with data-driven email marketing campaigns that deliver measurable results.</p>
            <div class="email-growth__actions"><a href="{{ route('contact') }}">Plan Your Campaign <span>→</span></a><a href="#email-services">Explore Services</a></div>
            <div class="email-growth__rating"><b class="email-growth__google">G</b> <strong>4.8/5</strong> Google Rating <span>|</span> Trusted by 400+ businesses</div>
        </div>
        <div class="email-growth__visual" aria-label="Illustration of an email campaign dashboard">
            <div class="email-growth__plane">➤</div><div class="email-growth__screen"><strong>Email Campaign</strong><div class="email-growth__dashboard"><div class="email-growth__mail">✉</div><div class="email-growth__chart"><i></i><i></i><i></i><i></i><i></i></div><div class="email-growth__metrics"><small>Open Rate <b>17.69% ↑</b></small><small>Click Rate <b>4.82% ↑</b></small><small>Conversion <b>3.21% ↑</b></small></div></div></div><div class="email-growth__base"></div>
        </div>
    </section>
    <div class="email-growth__logos" aria-label="Clients"><span>SANJARI <small>RECYCLING</small></span><span>PollaTech</span><span>AL BUSHRA</span><span>MUMBAI DARSHAN</span><span>STOCKSOVET</span><span>Stopp<span>Over</span></span></div>
    <div class="email-growth__stats"><div><i>✉</i><p><strong>10M+</strong><span>Emails Delivered</span></p></div><div><i>♧</i><p><strong>400+</strong><span>Businesses Served</span></p></div><div><i>▥</i><p><strong>84%</strong><span>Brands Use Email</span></p></div><div><i>☆</i><p><strong>4.8★</strong><span>Google Rating</span></p></div></div>
    <section class="email-growth__services" id="email-services"><div class="email-growth__heading"><span>OUR EMAIL MARKETING SERVICES</span><h2>Types of Email Campaigns We Create</h2></div><div class="email-growth__cards">@foreach($campaigns as [$icon, $title, $copy])<article><i aria-hidden="true">{{ $icon }}</i><h3>{{ $title }}</h3><p>{{ $copy }}</p></article>@endforeach</div></section>
    <section class="email-growth__why"><div class="email-growth__envelope" aria-hidden="true"><div>＠</div><span>✉</span><b>➤</b></div><div><h2>Why Choose Trivo for<br>Email Marketing?</h2><ul>@foreach(['Targeted and personalized campaigns', 'High-converting, brand-aligned email designs', 'Automated email sequences that save time', 'Audience segmentation for better engagement', 'A/B testing to improve open and click-through rates', 'Detailed performance tracking and actionable insights'] as $benefit)<li>{{ $benefit }}</li>@endforeach</ul></div></section>
    <section class="email-growth__process"><div class="email-growth__heading"><h2>Our Process</h2></div><div class="email-growth__steps">@foreach($steps as [$icon, $title, $copy])<article><b>{{ $loop->iteration }}</b><i aria-hidden="true">{{ $icon }}</i><div><h3>{{ $title }}</h3><p>{{ $copy }}</p></div></article>@endforeach</div></section>
    <section class="email-growth__cta service-bottom-cta"><div><h2>Ready to Grow with Email Marketing?</h2><p>Let’s build a customized email strategy to boost engagement,<br> conversions, and long-term customer loyalty.</p></div><a href="{{ route('contact') }}">Get a Free Consultation <span>→</span></a><div aria-hidden="true">✉</div></section>
</article>
    @elseif ($record->path === '/amazon-shopping')
    @php
        $amCategories = [
            ['◉', 'Electronics & Gadgets', 'Smartphones, laptops, smartwatches, and accessories.'],
            ['▤', 'Books & Stationery', 'Bestsellers, academic books, and office supplies.'],
            ['♧', 'Fashion & Apparel', 'Clothing, shoes, and accessories for every style.'],
            ['✦', 'Beauty & Personal Care', 'Skincare, haircare, and grooming essentials.'],
            ['⌂', 'Home & Kitchen', 'Furniture, appliances, home décor, and cookware.'],
            ['▥', 'Groceries & Household Essentials', 'Daily needs, packaged foods, and cleaning supplies.'],
        ];
        $amServices = [['Amazon Prime', 'Shopping and entertainment benefits for eligible members.'], ['Amazon Fresh & Pantry', 'Groceries and household essentials where available.'], ['Subscribe & Save', 'Scheduled deliveries and eligible savings.'], ['Amazon Global Store', 'Access to eligible international products.'], ['Amazon Pay', 'A digital payment option for eligible purchases.']];
        $amBenefits = [['◇', 'Vast Product Selection', 'Explore products across a wide range of categories.'], ['⌁', 'Competitive Prices & Deals', 'Discover offers and compare available prices.'], ['▰', 'Fast & Reliable Delivery', 'Delivery options vary by product and location.'], ['♢', 'Secure Payment Options', 'Choose from available payment methods at checkout.'], ['☆', 'Customer Reviews & Ratings', 'Use customer feedback to help inform purchases.'], ['↻', 'Easy Returns & Refunds', 'Review the applicable return policy before purchase.']];
        $amSteps = [['Discover Products', 'Search and browse products across categories.'], ['Compare Products & Reviews', 'Explore details, prices, and customer feedback.'], ['Add to Cart & Checkout', 'Choose your items and complete checkout.'], ['Track Your Order', 'Follow delivery updates for your purchase.']];
    @endphp
    <article class="am-page">
        <section class="am-hero"><div class="am-wrap am-hero__grid"><div class="am-hero__copy"><span class="am-badge">AMAZON SHOPPING</span><h1>Your Ultimate<br><em>Online Marketplace</em></h1><p>Amazon is the world’s leading online marketplace, offering millions of products, seamless shopping experiences, and fast delivery. Whether you’re searching for electronics, fashion, home essentials, or daily necessities, Amazon provides everything in one place.</p><div class="am-actions"><a class="am-button" href="{{ route('contact') }}">Let’s Grow Your Amazon Business <span aria-hidden="true">→</span></a><a class="am-button am-button--outline" href="{{ route('contact') }}">Get In Touch</a></div><div class="am-hero__benefits"><span>↗ More Visibility</span><span>◇ Higher Conversions</span><span>⚡ Better ROI</span></div></div><div class="am-hero__visual"><img src="{{ asset('images/amazon-shopping/hero-reference.png') }}" alt="Illustrative Amazon shopping dashboard from the design mockup; figures are examples" width="634" height="345" fetchpriority="high"><small>Illustrative dashboard</small></div></div></section>
        <section class="am-overview am-wrap" aria-label="Amazon shopping categories and services"><div class="am-panel am-panel--categories"><h2><span aria-hidden="true">▦</span> Amazon Shopping Categories</h2><div class="am-categories">@foreach ($amCategories as [$icon, $title, $description])<article><i aria-hidden="true">{{ $icon }}</i><p><strong>{{ $title }}</strong> – {{ $description }}</p></article>@endforeach</div></div><div class="am-panel am-panel--services"><h2><span aria-hidden="true">♕</span> Exclusive Amazon Services</h2><ul>@foreach ($amServices as [$title, $description])<li><strong>{{ $title }}</strong> – {{ $description }}</li>@endforeach</ul></div></section>
        <section class="am-detail am-wrap"><div class="am-why"><h2>Why Shop on Amazon?</h2><p>Explore a broad selection, convenient shopping tools, and delivery options in one marketplace.</p><div class="am-benefits">@foreach ($amBenefits as [$icon, $title, $description])<article><i aria-hidden="true">{{ $icon }}</i><h3>{{ $title }}</h3><p>{{ $description }}</p></article>@endforeach</div></div><div class="am-how"><h2>How to Shop on Amazon</h2><ol>@foreach ($amSteps as [$title, $description])<li><span>{{ $loop->iteration }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></li>@endforeach</ol></div></section>
        <section class="am-showcase am-wrap"><div><span class="am-eyebrow">AMAZON SHOPPING</span><h2>Explore the Amazon Marketplace</h2><p>Discover products, compare options, and find what you need across Amazon’s marketplace.</p></div><img src="{{ asset('wp-content/uploads/2025/03/amazone-marketplace.png') }}" alt="Illustration of an online marketplace" width="683" height="450" loading="lazy"></section>
        @include('partials.home-clients', ['headingId' => 'amazon-clients-title', 'showTrustedPartnershipsBadge' => false])
        <section class="am-cta am-wrap service-bottom-cta"><span aria-hidden="true">a</span><h2>Ready to Grow Your Business with Amazon?</h2><p>Let’s build a stronger online presence and create better opportunities for your business with strategic Amazon solutions.</p><a class="am-button am-button--light" href="{{ route('contact') }}">Let’s Talk About Your Project <span aria-hidden="true">→</span></a></section>
    </article>
    @elseif ($record->path === '/google-shopping')
    @php
        $gsHighlights = [['◇', 'Product Feed Optimization', 'Accurate, high-performing product data.'], ['⚒', 'Smart Bidding', 'Get more sales from your budget.'], ['G', 'Merchant Center Setup', 'End-to-end setup and management.'], ['▥', 'Performance Tracking', 'Measure, improve, and grow ROI.']];
        $gsBenefits = [['image', 'Showcase Products Visually', 'Display your products with images, prices, and store information.'], ['cart', 'Reach Ready-to-Buy Shoppers', 'Target users who are actively searching for products like yours.'], ['click', 'Improve Click-Through Rates', 'Use product-first listings that attract more clicks than text ads.'], ['chart', 'Measure What Drives Revenue', 'Track performance, sales, and ROI with actionable insights.']];
        $gsSteps = [['Optimize Your Feed', 'Improve product titles, images, attributes, and category mapping for higher visibility.'], ['Launch & Manage Campaigns', 'Set up Google Shopping campaigns with smart bidding and the right targeting.'], ['Track & Improve Performance', 'Monitor results, analyze insights, and make ongoing optimizations to maximize ROI.']];
    @endphp
    <article class="gs-page">
        <section class="gs-hero"><div class="gs-wrap gs-hero__grid"><div class="gs-hero__copy"><span class="gs-badge">GOOGLE SHOPPING MANAGEMENT</span><h1>Turn Product Searches<br>Into <em>More Sales</em></h1><p>Google Shopping showcases your products with images, prices, and store details directly in search results, helping you reach high-intent shoppers and drive more qualified sales.</p><div class="gs-actions"><a class="gs-button" href="{{ route('contact') }}">Get a Free Shopping Ads Audit <span aria-hidden="true">→</span></a><a class="gs-button gs-button--outline" href="{{ route('contact') }}">Talk to Our Experts</a></div></div><div class="gs-hero__visual"><img src="{{ asset('images/google-shopping/hero-reference.png') }}" alt="Illustrative Google Shopping search results showing product listings" width="800" height="280" fetchpriority="high"></div></div></section>
        <div class="gs-wrap"><div class="gs-highlights" aria-label="Google Shopping services">@foreach ($gsHighlights as [$icon, $title, $description])<div><i aria-hidden="true">{{ $icon }}</i><p><strong>{{ $title }}</strong><span>{{ $description }}</span></p></div>@endforeach</div></div>
        <section class="gs-why gs-wrap"><div class="gs-why__heading"><h2>Why Google Shopping?</h2><p>A powerful eCommerce advertising solution that helps your products stand out, attract qualified buyers, and drive higher conversions with visually rich, intent-based listings.</p></div><div class="gs-benefits">@foreach ($gsBenefits as [$icon, $title, $description])<article><span class="gs-benefits__icon" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">@if ($icon === 'image')<rect x="5" y="7" width="38" height="34" rx="3"/><circle cx="17" cy="17" r="4"/><path d="m9 35 10-10 7 6 6-7 8 11"/>@elseif ($icon === 'cart')<path d="M5 8h5l4 22h23l5-16H12M16 38h.1M34 38h.1"/><circle cx="16" cy="38" r="2"/><circle cx="34" cy="38" r="2"/>@elseif ($icon === 'click')<path d="m21 19 15 15-6 1-2 6-8-16-3 7-3-20 17 11-10-4ZM10 6l-2-3M5 13H2M12 3l1-3M37 15h4"/>@else<path d="M8 40h33M12 35V23h6v12M23 35V16h6v19M34 35V8h6v27"/>@endif</svg></span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></article>@endforeach</div></section>
        <section class="gs-workflow gs-wrap"><div class="gs-workflow__visual"><img src="{{ asset('images/google-shopping/merchant-reference.png') }}" alt="Illustrative Merchant Center product feed with sample products and approval statuses" width="600" height="210" loading="lazy"><small>Illustrative product feed</small></div><div class="gs-workflow__copy"><h2>From Product Feed to Profitable Campaigns</h2><ol>@foreach ($gsSteps as [$title, $description])<li><span>{{ $loop->iteration }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></li>@endforeach</ol></div></section>
        <section class="gs-cta gs-wrap service-bottom-cta"><div class="gs-cta__icon" aria-hidden="true">G</div><h2>Ready to Grow Your Online Store?</h2><p>Let’s set up and optimize your Google Shopping campaigns to drive more traffic, higher conversions, and real sales growth.</p><a class="gs-button gs-button--light" href="{{ route('contact') }}">Get Started <span aria-hidden="true">→</span></a></section>
    </article>
    @elseif ($record->path === '/social-media-marketing')
    @php
        $smPlatforms = [['instagram', 'Instagram', '◎'], ['facebook', 'Facebook', 'f'], ['linkedin', 'LinkedIn', 'in'], ['youtube', 'YouTube', '▶']];
        $smServices = [
            ['layers', 'Organic Social & Content', 'Build brand awareness and engagement with platform-specific, high-quality content.'],
            ['megaphone', 'Paid Social Campaigns', 'Run targeted, high-performing ad campaigns to reach the right audience and drive results.'],
            ['people', 'Community & Growth', 'Manage your brand, engage your audience, and grow a loyal, active community.'],
        ];
        $smSteps = [['⌕', 'Discover', 'Understand your brand, audience, and growth goals.'], ['◎', 'Strategize', 'Create a platform-wise strategy and content plan.'], ['◇', 'Create', 'Produce engaging, on-brand content and campaigns.'], ['▥', 'Optimize', 'Track performance, learn, and continuously improve results.']];
        $smCampaigns = [['LP-Instagram-Content-Overview.png', 'Beauty and fragrance'], ['Sell-Sold-instagram-smm.png', 'Retail and ecommerce'], ['Arihant-Linkedin.png', 'Business and industry'], ['LP-Facebook-Content-Overview.png', 'Social content']];
    @endphp
    <article class="smg-page">
        <section class="smg-hero"><div class="smg-wrap smg-hero__grid"><div class="smg-hero__copy"><span class="smg-badge">SOCIAL MEDIA MARKETING</span><h1>{{ $socialIntro['title'] ?? $record->title }}</h1>@if ($socialIntro){!! $socialIntro['paragraph'] !!}@endif<div class="smg-actions"><a class="smg-button" href="{{ route('contact') }}">Get a Free Strategy Call <span aria-hidden="true">→</span></a><a class="smg-text-link" href="#smg-services">Explore Our Services</a></div><small>Strategy • Creative • Performance</small></div><div class="smg-hero__visual"><div class="smg-orbit smg-orbit--one"></div><div class="smg-orbit smg-orbit--two"></div><img src="{{ asset('wp-content/uploads/2026/03/social-media-marketing-design-concept-with-people-smartphone-flat-illustration_559317-1986.png') }}" alt="Illustration of social media content creation" fetchpriority="high"><span class="smg-float smg-float--heart" aria-hidden="true">♥</span><span class="smg-float smg-float--like" aria-hidden="true">↗</span><div class="smg-visual-card" aria-hidden="true"><strong>Social Growth</strong><div><i></i><i></i><i></i><i></i></div></div></div></div></section>
        <div class="smg-wrap"><div class="smg-platforms" aria-label="Social media platforms"><strong>Platforms we grow</strong><div class="smg-platforms__list">@foreach ($smPlatforms as [$platform, $name, $mark])<span><i class="smg-platform smg-platform--{{ $platform }}" aria-hidden="true">@if ($platform === 'instagram')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.7"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/></svg>@elseif ($platform === 'tiktok')<img src="{{ asset('wp-content/uploads/2023/05/tiktok.svg') }}" alt="">@elseif ($platform === 'snapchat')<svg viewBox="0 0 24 24" fill="#fff" stroke="#111" stroke-width="1.1" stroke-linejoin="round"><path d="M12 3c-2.7 0-4 2-4 4.5v3c-.5.5-1.5-.4-2-.3-.7.2-.7.9 0 1.2l2 .8c-.3 2.2-2.2 4.1-4 4.8-.4.2-.4.7.1.9l2.2.5c.4.1.4 1 1.1 1.1.8.1 1.7-.4 2.4-.3.7.1 1.2.8 2.2.8s1.5-.7 2.2-.8c.7-.1 1.6.4 2.4.3.7-.1.7-1 1.1-1.1l2.2-.5c.5-.2.5-.7.1-.9-1.8-.7-3.7-2.6-4-4.8l2-.8c.7-.3.7-1 0-1.2-.5-.1-1.5.8-2 .3v-3C16 5 14.7 3 12 3Z"/></svg>@else{{ $mark }}@endif</i>{{ $name }}</span>@endforeach</div></div></div>
        <section class="smg-services smg-wrap" id="smg-services" data-smg-reveal><h2>Social media that moves your business forward</h2><div class="smg-services__grid">@foreach ($smServices as [$icon, $title, $description])<article class="smg-service"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">@if ($icon === 'layers')<path d="m24 5 19 10-19 10L5 15 24 5ZM5 23l19 10 19-10M5 31l19 10 19-10"/>@elseif ($icon === 'megaphone')<path d="M8 19h9l19-9v28l-19-9H8zM17 29l4 9h5l-3-7M40 19c2 2 2 8 0 10"/>@else<circle cx="24" cy="16" r="7"/><path d="M10 39v-3c0-7 6-12 14-12s14 5 14 12v3H10ZM8 20a6 6 0 1 1 5-10M40 20a6 6 0 1 0-5-10M5 35v-2c0-4 2-7 5-8M43 35v-2c0-4-2-7-5-8"/>@endif</svg><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div><a href="{{ route('contact') }}" aria-label="Discuss {{ $title }}">→</a></article>@endforeach</div></section>
        <section class="smg-strategy smg-wrap" data-smg-reveal aria-labelledby="smg-strategy-title">
            <div class="smg-strategy__copy"><span class="smg-badge">OUR APPROACH</span><h2 id="smg-strategy-title">Engage, Convert, and Grow with Strategic Social Media Marketing</h2><p>Our expert social media marketing services help businesses build strong brand awareness, engage with target audiences, and drive real conversions. Through data-driven strategies and high-impact campaigns, we ensure your brand stands out across major platforms.</p><ul><li><strong>Increase Brand Awareness</strong> – Connect with potential customers.</li><li><strong>Boost Engagement</strong> – Build relationships with interactive content.</li><li><strong>Drive Website Traffic</strong> – Bring social media audiences to your website.</li><li><strong>Maximize ROI</strong> – Improve campaign efficiency through ongoing optimization.</li></ul></div>
            <div class="smg-strategy__media"><img src="{{ asset('wp-content/uploads/2025/03/360_F_574918245_3pPPZlxa50g6R8sSqT14lcwnNwSVOflS.jpg') }}" alt="Social media marketing illustration" loading="lazy"></div>
        </section>
        <section class="smg-process smg-wrap" id="smg-process" data-smg-reveal><div class="smg-process__top"><div class="smg-process__intro"><h2>A smarter approach<br>to social growth</h2><p>A data-driven, end-to-end process that turns your social presence into real business results.</p></div><div class="smg-steps">@foreach ($smSteps as [$icon, $title, $description])<article><span aria-hidden="true">{{ $icon }}</span><h3>{{ $title }}</h3><p>{{ $description }}</p></article>@endforeach</div></div><div class="smg-benefits"><div><i>◎</i><p><strong>Greater Reach</strong><span>Get your brand in front of the right audience.</span></p></div><div><i>♡</i><p><strong>Stronger Engagement</strong><span>Build meaningful interactions and brand affinity.</span></p></div><div><i>↗</i><p><strong>More Qualified Leads</strong><span>Turn engagement into real business opportunities.</span></p></div></div></section>
        <section class="smg-work smg-wrap" data-smg-reveal><div class="smg-work__copy"><span class="smg-badge">OUR WORK</span><h2>Featured Social<br>Media Campaigns</h2><p>A glimpse of our social media work that has helped brands build awareness, engagement, and real business growth.</p><a class="smg-button" href="{{ route('portfolio') }}">View Full Portfolio <span aria-hidden="true">→</span></a></div><div class="smg-campaigns">@foreach ($smCampaigns as [$image, $category])<a href="{{ route('portfolio') }}"><img src="{{ asset('wp-content/uploads/2026/05/'.$image) }}" alt="{{ $category }} social media campaign" loading="lazy"><span>{{ $category }}</span></a>@endforeach</div></section>
        <section class="smg-cta smg-wrap service-bottom-cta" data-smg-reveal><h2>Ready to make social work<br>harder for your brand?</h2><p>Let’s create a social media strategy that builds awareness, drives engagement, and delivers real business growth.</p><a class="smg-button" href="{{ route('contact') }}">Let’s Build Your Strategy <span aria-hidden="true">→</span></a></section>
    </article>
    @elseif ($record->path === '/rate-optimization')
    @php
        $roFocus = [
            ['chart', 'Conversion Rate Optimization', 'Improve on-site experiences, remove friction, and increase the percentage of visitors who take action.'],
            ['layers', 'Pricing & Offer Strategy', 'Optimize pricing, offers, and promotions to drive higher conversions and revenue.'],
            ['people', 'Customer Journey Optimization', 'Enhance the end-to-end customer experience to reduce drop-offs and boost ROI.'],
        ];
        $roSteps = [
            ['01', 'Audit', 'Analyze performance, user behavior, and opportunities.'],
            ['02', 'Identify', 'Pinpoint high-impact changes in pricing, content, and UX.'],
            ['03', 'Test', 'Run data-driven experiments (A/B tests) to find what works best.'],
            ['04', 'Optimize', 'Implement winning changes and scale performance.'],
        ];
    @endphp
    <article class="ro-page service-page--rate-optimization">
        <section class="ro-hero"><div class="ro-wrap ro-hero__grid">
            <div class="ro-hero__copy"><span class="ro-badge">RATE OPTIMIZATION</span><h1>Turn More Visitors<br>Into <em>Revenue</em></h1><p>Improve your conversion rates, pricing performance, and overall revenue through data-led experimentation and continuous optimization.</p><div class="ro-actions"><a class="ro-button" href="{{ route('contact') }}">Get a Free Rate Audit <span aria-hidden="true">→</span></a><a class="ro-link" href="#ro-process">Explore Our Approach</a></div></div>
            <div class="ro-visual" aria-label="Illustrative conversion analytics dashboard"><div class="ro-dashboard"><span>Conversion Rate</span><strong>Improving <span>↗</span></strong><small>Illustrative trend</small><svg viewBox="0 0 400 210" fill="none" aria-hidden="true"><defs><linearGradient id="ro-chart-fill" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#9cc5ff" stop-opacity=".8"/><stop offset="1" stop-color="#eaf3ff" stop-opacity=".2"/></linearGradient></defs><path d="M12 178H390M12 128H390M12 78H390" stroke="#dbe6f6"/><path d="M12 178 70 157 116 150 151 120 208 120 265 78 316 84 386 30V195H12Z" fill="url(#ro-chart-fill)"/><path class="ro-chart-line" d="M12 178 70 157 116 150 151 120 208 120 265 78 316 84 386 30" stroke="#1264f5" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><g fill="#fff" stroke="#1264f5" stroke-width="4"><circle cx="70" cy="157" r="6"/><circle cx="151" cy="120" r="6"/><circle cx="208" cy="120" r="6"/><circle cx="265" cy="78" r="6"/><circle cx="316" cy="84" r="6"/><circle cx="386" cy="30" r="7"/></g></svg></div><div class="ro-floating ro-floating--top"><small>Revenue</small><b>Growth ↗</b></div><div class="ro-visual__labels"><span><i>↗</i>Higher<br>Conversions</span><span><i>◇</i>Better<br>Pricing</span><span><i>▥</i>More<br>Revenue</span></div></div>
        </div></section>
        <div class="ro-wrap"><div class="ro-benefits" aria-label="Optimization benefits"><div><i>◎</i><p><strong>Higher Conversion</strong><span>Turn more traffic into customers</span></p></div><div><i>◇</i><p><strong>Smarter Pricing</strong><span>Maximize value and profit</span></p></div><div><i>▥</i><p><strong>Sustainable Growth</strong><span>Drive long-term revenue gains</span></p></div></div></div>
        <section class="ro-focus ro-wrap" id="ro-focus" data-ro-reveal><div class="ro-heading"><span>OUR FOCUS</span><h2>Where We Find Revenue Opportunities</h2></div><div class="ro-focus__grid">@foreach ($roFocus as [$icon, $title, $description])<article class="ro-card"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">@if ($icon === 'chart')<rect x="5" y="7" width="38" height="28" rx="2"/><path d="M16 42h16M24 35v7M11 28l8-8 6 4 10-11M29 13h6v6"/>@elseif ($icon === 'layers')<path d="m24 5 19 10-19 10L5 15 24 5ZM5 23l19 10 19-10M5 31l19 10 19-10"/>@else<circle cx="24" cy="16" r="7"/><path d="M11 39v-3c0-7 5-12 13-12s13 5 13 12v3H11ZM9 20a6 6 0 1 1 5-10M39 20a6 6 0 1 0-5-10M6 35v-2c0-4 2-7 5-8M42 35v-2c0-4-2-7-5-8"/>@endif</svg><h3>{{ $title }}</h3><p>{{ $description }}</p><a href="{{ route('contact') }}" aria-label="Discuss {{ $title }}">→</a></article>@endforeach</div></section>
        <section class="ro-process ro-wrap" id="ro-process" data-ro-reveal><div class="ro-heading"><span>OUR PROCESS</span><h2>A Clear Path to Better Performance</h2></div><div class="ro-steps">@foreach ($roSteps as [$number, $title, $description])<article><span class="ro-step__icon" aria-hidden="true">{{ $number }}</span><h3>{{ $loop->iteration }}. {{ $title }}</h3><p>{{ $description }}</p></article>@endforeach</div></section>
        @if (!empty($rateSections))
            <div class="ro-insights ro-wrap" aria-label="Our optimization expertise" data-ro-reveal>
                @foreach ($rateSections as $rateSection)
                    {!! $rateSection !!}
                @endforeach
            </div>
        @endif
        <section class="ro-case ro-wrap" data-ro-reveal><div class="ro-case__copy"><span class="ro-badge">OUR APPROACH</span><h2>Real Results, Higher Revenue</h2><p>We use focused optimization strategies to help businesses improve the customer journey and make more of their traffic.</p><a class="ro-button" href="{{ route('portfolio') }}">See How We Improve Performance <span aria-hidden="true">→</span></a></div><div class="ro-case__chart"><strong>Conversion Rate</strong><span>Illustrative trend, not client results</span><svg viewBox="0 0 400 150" fill="none" aria-hidden="true"><path d="M8 130H392M8 90H392M8 50H392" stroke="#dce6f5"/><path d="M8 130 110 104 210 86 300 63 390 16V140H8Z" fill="#e0edff"/><path d="M8 130 110 104 210 86 300 63 390 16" stroke="#1264f5" stroke-width="4" stroke-linecap="round"/><g fill="#fff" stroke="#1264f5" stroke-width="4"><circle cx="110" cy="104" r="5"/><circle cx="210" cy="86" r="5"/><circle cx="300" cy="63" r="5"/><circle cx="390" cy="16" r="5"/></g></svg></div><div class="ro-case__metrics"><p><b>↗</b><span>Stronger<br>Conversions</span></p><p><b>↗</b><span>Revenue<br>Opportunities</span></p></div></section>
        <section class="ro-cta ro-wrap service-bottom-cta" data-ro-reveal><h2>Ready to Unlock<br>More Revenue?</h2><p>Let’s analyze your current performance, identify quick wins, and create a rate optimization plan for measurable growth.</p><a class="ro-button ro-button--light" href="{{ route('contact') }}">Book Your Free Consultation <span aria-hidden="true">→</span></a></section>
    </article>
    @elseif ($record->path === '/graphic-design')
    @php
        $gdServices = [
            ['◇', 'Brand Identity Design', 'Logos, brand guidelines, colour schemes, and complete brand assets.'],
            ['▣', 'UI/UX Design', 'Modern, user-friendly and conversion-focused designs.'],
            ['▷', 'Motion Graphics & Animation', 'Engaging animations, explainer videos and dynamic visuals.'],
            ['♧', 'Marketing & Social Media Design', 'High-impact creatives, ad designs and campaign visuals.'],
            ['▤', 'Print & Collateral Design', 'Brochures, flyers, catalogues and corporate presentations.'],
            ['⬡', 'Packaging Design', 'Creative and market-ready packaging that stands out.'],
        ];
        $gdLogos = [['Sanjari-2.png', 'Sanjari'], ['Polla-Tech.png', 'Polla Tech'], ['Al-Bushra.png', 'Al Bushra'], ['Mumbai-Darshan.png', 'Mumbai Darshan'], ['Stock-Sovet.png', 'Stock Sovet'], ['Stop-Over.png', 'Stop Over']];
        $gdProjects = [['Luhaif Perfumes', 'Luhaif-Thumbnail.png', '/luhaif-perfumes'], ['Mumbai Darshan', 'Mumbai-Thumbnail.png', '/mumbai-darshan'], ['Sell Sold', 'Sell-Sold-Thumbnail.png', '/sell-sold']];
        $gdReviews = $testimonials ?? [];
        $gdExpertise = [
            ['identity', 'Brand Identity Design', 'Craft a unique and memorable brand presence with logos, colour schemes, and typography that define your identity.'],
            ['social', 'Social Media Graphics', 'Connect with your audience through eye-catching posts, banners, and advertising creatives.'],
            ['motion', 'Motion Graphics & Animation', 'Bring your brand to life with dynamic animations, explainer videos, and engaging motion graphics.'],
            ['interface', 'UI/UX & Website Graphics', 'Enhance user experience with considered interfaces, icons, and website elements.'],
        ];
    @endphp
    <article class="gd-page">
        <section class="gd-hero"><div class="gd-wrap gd-hero__grid"><div class="gd-hero__copy"><span class="gd-pill">GRAPHIC DESIGN</span><h1>Creative Designs<br>That Build<br><em>Stronger Brands</em></h1><p>Elevate your brand with visually stunning, creativity-driven, and impact-focused graphic design solutions.</p><div class="gd-actions"><a class="gd-button" href="{{ route('contact') }}">Get a Design Proposal <span>→</span></a><a class="gd-button gd-button--outline" href="{{ route('portfolio') }}">View Portfolio</a></div><div class="gd-rating"><b>G</b><strong>4.8/5</strong> Google Rating <span>│</span> Trusted by businesses</div></div><div class="gd-hero__visual"><img src="{{ asset('wp-content/uploads/2025/03/Graphic-Design-Services.png') }}" alt="Graphic design illustration" fetchpriority="high"><span class="gd-float gd-float--one">✦</span><span class="gd-float gd-float--two">✎</span><span class="gd-float gd-float--three">◈</span></div></div></section>
        <div class="gd-wrap"><div class="gd-logos" aria-label="Client logos">@foreach ($gdLogos as [$file, $name])<img src="{{ asset('wp-content/uploads/2026/03/'.$file) }}" alt="{{ $name }}" loading="lazy">@endforeach</div><div class="gd-stats"><div><i>◇</i><p><strong>10+</strong><span>Years of Experience</span></p></div><div><i>♧</i><p><strong>400+</strong><span>Projects Delivered</span></p></div><div><i>✦</i><p><strong>Creative</strong><span>Design Solutions</span></p></div><div><i>☆</i><p><strong>4.8/5</strong><span>Google Rating</span></p></div></div></div>
        <section class="gd-services gd-wrap" id="gd-services"><div class="gd-heading"><span>OUR GRAPHIC DESIGN SERVICES</span><h2>End-to-End Design Solutions for Every Brand Need</h2></div><div class="gd-services__grid">@foreach ($gdServices as [$icon, $name, $description])<a class="gd-service" href="{{ route('contact') }}"><i aria-hidden="true">{{ $icon }}</i><div><h3>{{ $name }}</h3><p>{{ $description }}</p></div><b aria-hidden="true">→</b></a>@endforeach</div></section>
        <section class="gd-expertise gd-wrap" aria-labelledby="gd-expertise-title">
            <div class="gd-expertise__header"><div><span>OUR EXPERTISE</span><h2 id="gd-expertise-title">Designs Backed by Insights</h2></div><a class="gd-button gd-button--dark" href="{{ url('/marketing-solutions') }}">View All Solutions <span aria-hidden="true">→</span></a></div>
            <div class="gd-expertise__grid">
                @foreach ($gdExpertise as [$icon, $title, $description])
                    <article class="gd-expertise__item">
                        <span class="gd-expertise__icon gd-expertise__icon--{{ $icon }}" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">@if ($icon === 'identity')<circle cx="24" cy="24" r="15"/><path d="M24 9v30M9 24h30M14 14l20 20M34 14 14 34"/><circle cx="24" cy="24" r="5" fill="currentColor" stroke="none"/>@elseif ($icon === 'social')<path d="M11 19h7l15-7v24l-15-7h-7zM18 29l3 8h5l-3-7M37 19c2 2 2 8 0 10"/>@elseif ($icon === 'motion')<rect x="7" y="10" width="34" height="28" rx="5"/><path d="m21 17 10 7-10 7z" fill="currentColor" stroke="none"/>@else<rect x="7" y="9" width="34" height="25" rx="3"/><path d="M17 40h14M24 34v6M13 16h12M13 21h20M13 26h15"/>@endif</svg></span>
                        <h3>{{ $title }}</h3><p>{{ $description }}</p><a href="{{ route('contact') }}">Learn more <span aria-hidden="true">→</span></a>
                    </article>
                @endforeach
            </div>
        </section>
        <section class="gd-tools gd-wrap" aria-labelledby="gd-tools-title">
            <div class="gd-heading"><span>OUR CREATIVE TOOLKIT</span><h2 id="gd-tools-title">Tools for Ideas That Stand Out</h2><p>From first concepts to finished assets, the right tools help bring creative ideas to life.</p></div>
            <div class="gd-tools__grid">
                <div class="gd-tool"><svg viewBox="0 0 64 64" role="img" aria-label="Photoshop"><rect x="3" y="3" width="58" height="58" rx="14" fill="#001e36"/><text x="32" y="42" fill="#31a8ff" font-size="28" font-family="Arial,sans-serif" font-weight="700" text-anchor="middle">Ps</text></svg><strong>Photoshop</strong><span>Image editing</span></div>
                <div class="gd-tool"><svg viewBox="0 0 64 64" role="img" aria-label="Illustrator"><rect x="3" y="3" width="58" height="58" rx="14" fill="#330d00"/><text x="32" y="42" fill="#ff9a00" font-size="28" font-family="Arial,sans-serif" font-weight="700" text-anchor="middle">Ai</text></svg><strong>Illustrator</strong><span>Vector design</span></div>
                <div class="gd-tool"><svg viewBox="0 0 64 64" role="img" aria-label="Figma"><rect x="3" y="3" width="58" height="58" rx="14" fill="#f3f2ff"/><path d="M25 12h7v13h-7a6.5 6.5 0 0 1 0-13Z" fill="#f24e1e"/><path d="M32 12h7a6.5 6.5 0 1 1 0 13h-7Z" fill="#ff7262"/><path d="M25 25h7v13h-7a6.5 6.5 0 1 1 0-13Z" fill="#a259ff"/><circle cx="38.5" cy="31.5" r="6.5" fill="#1abcfe"/><path d="M25 38h7v6.5a6.5 6.5 0 1 1-7-6.5Z" fill="#0acf83"/></svg><strong>Figma</strong><span>Interface design</span></div>
                <div class="gd-tool"><svg viewBox="0 0 64 64" role="img" aria-label="InDesign"><rect x="3" y="3" width="58" height="58" rx="14" fill="#49021f"/><text x="32" y="42" fill="#ff61b6" font-size="27" font-family="Arial,sans-serif" font-weight="700" text-anchor="middle">Id</text></svg><strong>InDesign</strong><span>Print layouts</span></div>
                <div class="gd-tool"><svg viewBox="0 0 64 64" role="img" aria-label="After Effects"><rect x="3" y="3" width="58" height="58" rx="14" fill="#00005b"/><text x="32" y="42" fill="#9999ff" font-size="26" font-family="Arial,sans-serif" font-weight="700" text-anchor="middle">Ae</text></svg><strong>After Effects</strong><span>Motion graphics</span></div>
                <div class="gd-tool"><img src="{{ asset('wp-content/uploads/2025/08/canva-icon.png') }}" alt="Canva"><strong>Canva</strong><span>Creative content</span></div>
            </div>
        </section>
        <section class="gd-work gd-wrap"><div class="gd-work__copy"><span>OUR WORK</span><h2>Featured<br>Design Projects</h2><p>A glimpse of our creative work that has helped brands stand out, engage better and grow faster.</p><a class="gd-button gd-button--dark" href="{{ route('portfolio') }}">View Full Portfolio <span>→</span></a></div><div class="gd-projects" aria-label="Featured projects">@foreach ($gdProjects as [$name, $image, $path])<a href="{{ url($path) }}"><img src="{{ asset('wp-content/uploads/2026/05/'.$image) }}" alt="{{ $name }} project" loading="lazy"><span>{{ $name }}</span></a>@endforeach</div></section>
        <section class="gd-why gd-wrap"><div><h2>Why Choose Trivo<br>for Graphic Design?</h2><ul>@foreach (['Creative, brand-focused approach', 'Designs that drive engagement and conversions', 'Experienced and multi-skilled design team', 'Timely delivery with quality assurance', 'Scalable solutions for all design needs'] as $point)<li>{{ $point }}</li>@endforeach</ul></div><div class="gd-why__art" aria-hidden="true"><span>✒</span></div><div class="gd-why__values"><p><i>☆</i><strong>Creative Excellence</strong></p><p><i>↗</i><strong>Engaging Design</strong></p><p><i>◎</i><strong>Timely Delivery</strong></p></div></section>
        <section class="gd-cta gd-wrap service-bottom-cta"><div aria-hidden="true">◇</div><div><h2>Let’s Create Something<br>Amazing Together</h2><p>From brand identity to campaign creatives, we design visuals that make an impact. Tell us about your project.</p></div><a class="gd-button gd-button--light" href="{{ route('contact') }}">Start Your Project <span>→</span></a></section>
        @if ($gdReviews !== [])
        <section class="gd-reviews gd-wrap portfolio-page__reviews" aria-labelledby="gd-reviews-title">
            <h2 id="gd-reviews-title">What Our Happy Customers Are Saying</h2>
            <div class="portfolio-page__review-card" x-data="{ current: 0, total: {{ count($gdReviews) }} }">
                <div class="portfolio-page__testimonial-carousel home-results__testimonials" aria-label="Customer testimonials">
                    @foreach ($gdReviews as $testimonial)
                        <figure class="portfolio-page__testimonial home-results__testimonial" x-show="current === {{ $loop->index }}" @if (!$loop->first) style="display:none" @endif>
                            <blockquote><p>“{{ $testimonial['quote'] }}”</p></blockquote>
                            <figcaption><strong>{{ $testimonial['title'] }}</strong>@if ($testimonial['role'])<span>{{ $testimonial['role'] }}</span>@endif</figcaption>
                        </figure>
                    @endforeach
                    @if (count($gdReviews) > 1)
                        <div class="gd-reviews__controls" aria-label="Review navigation"><button type="button" aria-label="Previous review" @click="current = (current - 1 + total) % total">←</button><button type="button" aria-label="Next review" @click="current = (current + 1) % total">→</button></div>
                    @endif
                    <svg class="portfolio-page__review-arrow" viewBox="0 0 220 180" fill="none" aria-hidden="true"><path d="M22 8C8 53 4 97 51 98c52 1 77-54 123-28 20 11 31 32 37 58" stroke="currentColor" stroke-dasharray="4 7" stroke-linecap="round"/><path d="m202 124 10 5 5-10" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="portfolio-page__review-proof">
                    <div class="portfolio-page__review-rating" aria-label="Five stars, 798 plus client reviews"><span aria-hidden="true">★★★★★</span><small>798+ Client reviews</small></div>
                    <div class="portfolio-page__review-avatars" aria-hidden="true"><img src="{{ asset('wp-content/uploads/2023/05/happy-carefree-dark-skinned-rebellious-young-woman-enjoys-awesome-music-makes-rock-n-roll-gesture-has-fun-on-music-festival-or-cool-event-wears-casual-jumper-poses-against-pink-wall-300x300.jpg') }}" alt="" width="40" height="40" loading="lazy"><img src="{{ asset('wp-content/uploads/2023/05/pexels-andrea-piacquadio-3799837-300x300.jpg') }}" alt="" width="40" height="40" loading="lazy"><img src="{{ asset('wp-content/uploads/2023/05/pexels-mikhail-nilov-9301512-300x300.jpg') }}" alt="" width="40" height="40" loading="lazy"></div>
                    <a class="portfolio-page__reviews-link" href="https://share.google/V9Qv6dImscMPQSWGX" target="_blank" rel="noopener noreferrer">View all reviews <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
        @endif
    </article>
    @else
    <article class="paid-search-page service-page service-page--{{ trim($record->path, '/') }} {{ in_array($record->path, \App\Services\Content\ServicePageLayout::LOCATION_PATHS, true) ? 'location-page' : '' }}">
        @if ($record->path !== '/search-engine-optimization')
        <header class="paid-search-heading">
            @if ($record->path === '/paid-search-marketing')
                <div class="paid-search-hero__copy">
                    <span class="paid-search-hero__eyebrow"><span aria-hidden="true"></span> PERFORMANCE MARKETING</span>
                    <h1>{{ $record->title }}</h1>
                    <p>Show up when it matters. Turn high-intent searches into your next best customers.</p>
                    <div class="paid-search-hero__actions"><a class="paid-search-hero__cta" href="{{ route('contact') }}">Let’s plan your campaign <span aria-hidden="true">→</span></a></div>
                </div>
                <div class="paid-search-hero__visual" aria-hidden="true">
                    <div class="paid-search-hero__orbit paid-search-hero__orbit--one"></div>
                    <div class="paid-search-hero__orbit paid-search-hero__orbit--two"></div>
                    <div class="paid-search-hero__ad-card">
                        <div class="paid-search-hero__ad-top"><span class="paid-search-hero__google-word"><b>G</b><b>o</b><b>o</b><b>g</b><b>l</b><b>e</b></span><div class="paid-search-hero__search">marketing that moves you forward <b>⌕</b></div></div>
                        <div class="paid-search-hero__sponsored">Sponsored · trivo.in <span class="paid-search-hero__live"><i></i> LIVE</span></div>
                        <strong>Make every click count</strong>
                        <p>Reach the right people at the right moment.</p>
                        <div class="paid-search-hero__ad-lines"><span></span><span></span></div>
                    </div>
                    <div class="paid-search-hero__ads-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path fill="#4285f4" d="M23 6a7 7 0 0 1 10 3l11 20a7 7 0 1 1-12 7L21 16a7 7 0 0 1 2-10Z"/><path fill="#fbbc04" d="M18 9a7 7 0 0 1 12 7L17 39A7 7 0 1 1 5 32Z"/><circle fill="#34a853" cx="11" cy="35" r="7"/></svg></div>
                    <div class="paid-search-hero__chart" aria-hidden="true"><svg viewBox="0 0 160 100" fill="none"><path d="M8 83H152M8 58H152M8 33H152" stroke="#e4edfa"/><path d="M18 77h12V66H18zm24 0h12V57H42zm24 0h12V48H66zm24 0h12V35H90zm24 0h12V24h-12z" fill="#4885ff"/><path d="m12 72 35-31 25 9 37-26 29-16m-13 1 13-1-2 13" stroke="#27c86c" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                </div>
                <div class="paid-search-hero__ticker" aria-label="Paid search advantages"><div class="paid-search-hero__ticker-track"><span><i aria-hidden="true">◎</i> SEARCH WITH INTENT</span><span><i aria-hidden="true">◇</i> SMARTER SPEND</span><span><i aria-hidden="true">▥</i> MEASURABLE GROWTH</span><span><i aria-hidden="true">☆</i> REAL RESULTS</span></div></div>
            @else
                <h1>{{ $record->title }}</h1>
            @endif
        </header>
        @endif
        @if ($record->path === '/search-engine-optimization')
            <div class="seo-reference-design">
                <svg class="seo-reference-icon-defs" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                    <symbol id="seo-icon-chart" viewBox="0 0 24 24"><path d="M3 21h18M5 18v-5h3v5M10.5 18V8h3v10M16 18V3h3v15"/></symbol>
                    <symbol id="seo-icon-users" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><path d="M5 20v-2a7 7 0 0 1 14 0v2M4 10a2.5 2.5 0 0 1 2-4M20 10a2.5 2.5 0 0 0-2-4M2 19v-1a5 5 0 0 1 2-4M22 19v-1a5 5 0 0 0-2-4"/></symbol>
                    <symbol id="seo-icon-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5"/></symbol>
                    <symbol id="seo-icon-growth" viewBox="0 0 24 24"><path d="m3 18 6-6 4 3 8-9M15 6h6v6"/></symbol>
                    <symbol id="seo-icon-document" viewBox="0 0 24 24"><path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6M9 16h6"/></symbol>
                    <symbol id="seo-icon-sliders" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/><circle cx="8" cy="6" r="2" fill="currentColor"/><circle cx="16" cy="12" r="2" fill="currentColor"/><circle cx="10" cy="18" r="2" fill="currentColor"/></symbol>
                    <symbol id="seo-icon-rocket" viewBox="0 0 24 24"><path d="M14 4c3-2 6-2 7-1 1 1 1 4-1 7l-7 7-6-6 7-7ZM7 11l-3 1-2 4 5-1M13 17l-1 5 4-2 1-3M5 19l-2 2M8 20l-1 2"/><circle cx="16" cy="8" r="2"/></symbol>
                    <symbol id="seo-icon-page" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M6 6.5h.1M9 6.5h.1"/></symbol>
                    <symbol id="seo-icon-link" viewBox="0 0 24 24"><path d="m10 14 4-4M8 16l-1 1a4 4 0 0 1-6-6l4-4a4 4 0 0 1 6 0M16 8l1-1a4 4 0 0 1 6 6l-4 4a4 4 0 0 1-6 0" transform="translate(0 1) scale(.92)"/></symbol>
                    <symbol id="seo-icon-settings" viewBox="0 0 24 24"><path d="m10 2 4 0 .6 2.3 2 .9 2-1.2 2.8 2.8-1.2 2 .9 2L23 11v4l-2.3.6-.9 2 1.2 2-2.8 2.8-2-1.2-2 .9L14 24h-4l-.6-2.3-2-.9-2 1.2-2.8-2.8 1.2-2-.9-2L1 15v-4l2.3-.6.9-2-1.2-2L5.8 3.6l2 1.2 2-.9L10 2Z" transform="translate(1 0) scale(.92)"/><circle cx="12" cy="12" r="3.5"/></symbol>
                    <symbol id="seo-icon-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
                </svg>
                <section class="seo-reference-hero" aria-labelledby="seo-reference-title">
                    <div class="seo-reference-container seo-reference-hero__inner">
                        <div class="seo-reference-hero__copy">
                            <span class="seo-reference-eyebrow"><i aria-hidden="true"></i> Search engine optimisation</span>
                            <h1 id="seo-reference-title">Rank higher.<br>Grow <span>organically.</span></h1>
                            <p>Our SEO experts use strategic, data-driven techniques to help your website rank higher on Google, Bing and Yahoo — attracting more organic traffic, generating leads and increasing revenue.</p>
                            <div class="seo-reference-actions"><a class="seo-reference-button" href="{{ route('contact') }}">Start Growing with SEO <span aria-hidden="true">→</span></a></div>
                        </div>
                        <div class="seo-reference-art" aria-label="Illustration of a search ranking and organic traffic growth">
                            <div class="seo-reference-serp">
                                <div class="seo-reference-search-row"><span class="seo-reference-google" aria-hidden="true"><b>G</b><b>o</b><b>o</b><b>g</b><b>l</b><b>e</b></span><div class="seo-reference-serp__search">best services near me <span aria-hidden="true">⌕</span></div></div>
                                <div class="seo-reference-serp__result seo-reference-serp__result--first"><div class="seo-reference-serp__domain"><strong>Your Business</strong><b>#1</b></div><div class="seo-reference-serp__bar"></div><div class="seo-reference-serp__bar seo-reference-serp__bar--sub"></div></div>
                                <div class="seo-reference-serp__result"><div class="seo-reference-serp__bar seo-reference-serp__bar--other"></div><div class="seo-reference-serp__bar seo-reference-serp__bar--sub"></div></div>
                                <div class="seo-reference-serp__result"><div class="seo-reference-serp__bar seo-reference-serp__bar--other"></div><div class="seo-reference-serp__bar seo-reference-serp__bar--sub"></div></div>
                                <svg class="seo-reference-chart" viewBox="0 0 210 150" fill="none" aria-hidden="true"><g fill="#1264f5"><rect x="10" y="128" width="27" height="22" rx="3"/><rect x="46" y="112" width="27" height="38" rx="3"/><rect x="82" y="91" width="27" height="59" rx="3"/><rect x="118" y="68" width="27" height="82" rx="3"/><rect x="154" y="40" width="27" height="110" rx="3"/></g><path d="M8 110C72 92 128 55 169 12M145 16l24-5-3 25" stroke="#075be5" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div class="seo-reference-stat"><strong>+240% ↗</strong><span>Organic Traffic</span><small>Illustrative example</small></div>
                        </div>
                    </div>
                </section>
                <section class="seo-reference-values" aria-label="SEO benefits"><div class="seo-reference-container"><span><svg aria-hidden="true"><use href="#seo-icon-chart"/></svg>Higher search rankings</span><span><svg aria-hidden="true"><use href="#seo-icon-users"/></svg>Increased website traffic</span><span><svg aria-hidden="true"><use href="#seo-icon-layers"/></svg>Better user experience</span><span><svg aria-hidden="true"><use href="#seo-icon-growth"/></svg>Long-term growth</span></div></section>
                <section class="seo-reference-why" aria-label="Why SEO and why Trivo">
                    <div class="seo-reference-container">
                        <article class="seo-reference-why__card"><h2>Why SEO matters for your business</h2><p>SEO puts you in front of customers who are actively searching for your services. Most users click on first-page results — higher rankings mean more traffic and more trust.</p><ul><li>Increases website visibility</li><li>Builds trust and credibility</li><li>Drives organic traffic</li><li>Generates long-term results</li></ul></article>
                        <article class="seo-reference-why__card seo-reference-why__card--navy"><h2>Why choose Trivo for SEO?</h2><ul><li><svg aria-hidden="true"><use href="#seo-icon-chart"/></svg>Data-driven SEO strategies</li><li><svg aria-hidden="true"><use href="#seo-icon-users"/></svg>Experienced SEO experts</li><li><svg aria-hidden="true"><use href="#seo-icon-document"/></svg>Transparent reporting</li><li><svg aria-hidden="true"><use href="#seo-icon-sliders"/></svg>Customised solutions</li><li><svg aria-hidden="true"><use href="#seo-icon-rocket"/></svg>Focus on real business growth</li></ul></article>
                    </div>
                </section>
                <section class="seo-reference-services" id="seo-reference-services" aria-labelledby="seo-reference-services-title">
                    <div class="seo-reference-container"><div class="seo-reference-section-heading"><h2 id="seo-reference-services-title">Our complete SEO services</h2><p>A full range of SEO services designed to improve your visibility, drive organic traffic and increase conversions — tailored to your goals and continuously optimised.</p></div>
                        <div class="seo-reference-service-grid">
                            <article><span aria-hidden="true"><svg><use href="#seo-icon-page"/></svg></span><h3>On-Page SEO</h3><p>Optimising content, meta tags and site structure.</p><ul><li>Keyword research &amp; optimisation</li><li>SEO-friendly content creation</li><li>Meta tags, headers &amp; URL structuring</li><li>Image optimisation &amp; internal linking</li></ul></article>
                            <article><span aria-hidden="true"><svg><use href="#seo-icon-link"/></svg></span><h3>Off-Page SEO</h3><p>High-quality backlinks that build authority.</p><ul><li>High-quality link building</li><li>Guest blogging &amp; outreach</li><li>Social media &amp; brand mentions</li></ul></article>
                            <article><span aria-hidden="true"><svg><use href="#seo-icon-settings"/></svg></span><h3>Technical SEO</h3><p>Speed, mobile-friendliness and indexing.</p><ul><li>Website speed &amp; mobile optimisation</li><li>Fixing broken links &amp; redirects</li><li>Schema markup implementation</li><li>Secure HTTPS &amp; Core Web Vitals</li></ul></article>
                            <article><span aria-hidden="true"><svg><use href="#seo-icon-pin"/></svg></span><h3>Local SEO</h3><p>Rank in local searches and on Google Maps.</p><ul><li>Local SEO strategy</li><li>Google Business Profile optimisation</li><li>Local search visibility</li></ul></article>
                        </div>
                    </div>
                </section>
                <section class="seo-reference-impact" aria-labelledby="seo-impact-title"><div class="seo-reference-container"><div class="seo-reference-impact__heading"><span>THE IMPACT OF SEO</span><h2 id="seo-impact-title">How SEO Transforms Your Business</h2><p>Our search engine optimisation services help your business reach customers, build trust and create opportunities for growth.</p></div><div class="seo-reference-impact__grid"><article><svg aria-hidden="true"><use href="#seo-icon-chart"/></svg><h3>Higher Google Rankings</h3><p>Appear in front of potential customers at the right time.</p></article><article><svg aria-hidden="true"><use href="#seo-icon-users"/></svg><h3>More Qualified Leads</h3><p>Attract visitors who are ready to take action.</p></article><article><svg aria-hidden="true"><use href="#seo-icon-document"/></svg><h3>Better Brand Credibility</h3><p>Establish your business as an industry leader.</p></article><article><svg aria-hidden="true"><use href="#seo-icon-growth"/></svg><h3>Increased Website Traffic</h3><p>Drive consistent, high-quality visitors to your site.</p></article><article><svg aria-hidden="true"><use href="#seo-icon-sliders"/></svg><h3>Cost-Effective Marketing</h3><p>Get long-term results without ongoing ad spend.</p></article><article><svg aria-hidden="true"><use href="#seo-icon-layers"/></svg><h3>Higher Conversion Rates</h3><p>Optimise your site for better user experience and engagement.</p></article></div></div></section>
                <section class="seo-reference-cta seo-reference-container service-bottom-cta"><span class="seo-reference-cta__icon" aria-hidden="true"><svg><use href="#seo-icon-growth"/></svg></span><h2>Ready to grow your business with SEO?</h2><p>Let’s build a stronger online presence that drives more traffic, leads, and revenue.</p><a class="seo-reference-button" href="{{ route('contact') }}">Let’s Talk <span aria-hidden="true">→</span></a></section>
            </div>
        @else
            {!! $bodyHtml !!}
        @endif
        @if ($record->path === '/paid-search-marketing')
            <section class="paid-search-final service-bottom-cta" aria-labelledby="paid-search-final-title"><h2 id="paid-search-final-title">Ready to Turn Clicks Into Customers?</h2><p>Let’s build a paid search strategy that attracts the right audience and delivers measurable business growth.</p><div><a href="{{ route('contact') }}">Get a Free Consultation <span aria-hidden="true">→</span></a></div></section>
        @endif
    </article>
    @endif
@endsection
