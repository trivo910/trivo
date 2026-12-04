<div class="free-audit-popup">
    <dialog id="seo-audit-popup" class="free-audit__form-dialog" aria-labelledby="seo-audit-popup-title">
        <form class="free-audit__form" data-audit-download method="POST" action="{{ route('free-audit.generate') }}">
            @csrf
            @include('partials.enquiry-honeypot')
            <button type="button" class="free-audit__form-close" data-audit-form-close aria-label="Close audit form">×</button>
            <div class="free-audit__errors" data-audit-errors role="alert" hidden></div>
            <div><p class="free-audit__form-eyebrow">FREE SEO AUDIT</p><h2 id="seo-audit-popup-title">Download your SEO report.</h2></div>
            <div class="free-audit__fields">
                <div><input id="audit-name" name="name" type="text" placeholder="Your name" aria-label="Your name" autocomplete="name" maxlength="150" required></div>
                <div><input id="audit-email" name="email" type="email" placeholder="Email" aria-label="Email" autocomplete="email" maxlength="254" required></div>
                <div><input id="audit-phone" name="phone" type="tel" placeholder="Phone number" aria-label="Phone number" autocomplete="tel" maxlength="50" required></div>
                <div><input id="report-url" name="url" type="url" placeholder="Website URL (https://...)" aria-label="Website URL" inputmode="url" maxlength="2048" value="{{ is_string(request()->query('url')) ? request()->query('url') : '' }}" required></div>
            </div>
            <button type="submit">Download free SEO report <span aria-hidden="true">→</span></button>
        </form>
    </dialog>
    <dialog class="free-audit__dialog" data-audit-dialog aria-labelledby="audit-dialog-title" aria-describedby="audit-dialog-description">
        <div class="free-audit__spinner" data-audit-spinner aria-hidden="true"></div><h2 id="audit-dialog-title">Generating your report</h2>
        <p id="audit-dialog-description" role="status">We’re checking your website and preparing your PDF. This can take a few minutes; please keep this page open.</p>
        <div class="free-audit__dialog-actions" data-audit-actions hidden><a class="free-audit__download" data-audit-file download>Download report</a><button type="button" class="free-audit__close" data-audit-close>Close</button></div>
    </dialog>
</div>
