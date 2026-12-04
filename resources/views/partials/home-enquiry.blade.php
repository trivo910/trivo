@php($isAudit = $variant === 'audit')
@php($isMumbai = !$isAudit && request()->is('seo-company-mumbai', 'marketing-agency-in-bahrain', 'digital-marketing-agency-in-mumbai', 'social-media-marketing-agency-in-mumbai', 'performance-marketing-agency-nagpur'))
<section class="home-enquiry home-enquiry--{{ $variant }}" @if($isAudit) id="home-audit" @endif aria-label="{{ $isAudit ? 'Free marketing audit' : 'Get in touch' }}">
    <div class="home-enquiry__copy">
        @unless($isAudit)<p>In love with what we do?</p>@endunless
        <h2>{{ $isAudit ? 'Get your free marketing audit' : 'Let’s work together to have new approaches, new ideas and new ways of doing growing business.' }}</h2>
        <ul>
            @if($isAudit)
                <li>30-min strategy call</li><li>In-depth audit</li><li>Growth roadmap</li>
            @else
                <li>Business Analysis – Understanding your brand’s strengths and objectives.</li>
                <li>Audience Insights – Identifying and engaging the right customers.</li>
                <li>Market Evaluation – Keeping up with trends and seizing new opportunities.</li>
            @endif
        </ul>
    </div>
    <form class="home-enquiry__form" @if($isMumbai) x-data="{ step: 1 }" @endif @if($isAudit) data-audit-download @else data-home-enquiry data-lead-form @endif method="POST" action="{{ $isAudit ? route('free-audit.generate') : route('enquiries.store') }}">
        @csrf
        @unless($isAudit)<input type="hidden" name="form" value="proposal">@include('partials.enquiry-errors', ['formKey' => 'proposal'])@endunless
        @if($isAudit)<div class="free-audit__errors" data-audit-errors role="alert" hidden></div>@endif
        @include('partials.enquiry-honeypot')
        @unless($isAudit)<h3>Get In Touch</h3>@endunless
        <div class="home-enquiry__fields">
            <input type="text" name="name" maxlength="150" value="{{ old('form') === ($isAudit ? 'audit' : 'proposal') ? old('name') : '' }}" placeholder="Your name" aria-label="Your name" autocomplete="name" required>
            <input type="email" name="email" maxlength="254" value="{{ old('form') === ($isAudit ? 'audit' : 'proposal') ? old('email') : '' }}" placeholder="Email" aria-label="Email" autocomplete="email" required>
            <input @if($isMumbai) x-show="step === 2" x-cloak @endif type="tel" name="phone" maxlength="50" value="{{ old('form') === ($isAudit ? 'audit' : 'proposal') ? old('phone') : '' }}" placeholder="Phone number" aria-label="Phone number" autocomplete="tel" required>
            @if($isAudit)<input type="url" name="url" maxlength="2048" placeholder="Website URL (https://...)" aria-label="Website URL" required>@else<input @if($isMumbai) x-show="step === 2" x-cloak @endif type="text" name="company" maxlength="255" value="{{ old('form') === 'proposal' ? old('company') : '' }}" placeholder="Company name" aria-label="Company name" autocomplete="organization">@endif
        </div>
        @if($isMumbai)<button type="button" x-show="step === 1" @click="if ($el.form.elements.name.reportValidity() && $el.form.elements.email.reportValidity()) step = 2">NEXT</button>@endif
        <button @if($isMumbai) x-show="step === 2" x-cloak @endif type="submit">{{ $isAudit ? 'Download free SEO report' : 'Send me a proposal' }} <span aria-hidden="true">→</span></button>
        <p class="home-enquiry__hint">We will contact you about your enquiry.</p>
    </form>
</section>
