@php
    $issuedAt = now()->timestamp;
    $formToken = encrypt(json_encode([
        'issued_at' => $issuedAt,
        'nonce' => \Illuminate\Support\Str::random(24),
    ], JSON_THROW_ON_ERROR));
    $honeypotId = 'company-website-'.\Illuminate\Support\Str::random(16);
@endphp

<input type="hidden" name="lead_form_token" value="{{ $formToken }}">
<div class="lead-honeypot" aria-hidden="true">
    <label for="{{ $honeypotId }}">Company website</label>
    <input id="{{ $honeypotId }}" type="text" name="company_website" tabindex="-1" autocomplete="off">
</div>

@if (config('services.turnstile.enabled') && config('services.turnstile.site_key'))
    @once
        @push('scripts')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endpush
    @endonce
    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-action="lead_submit"></div>
@endif
