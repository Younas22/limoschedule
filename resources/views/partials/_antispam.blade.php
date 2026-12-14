{{-- Anti-spam: honeypot + signed render time + optional Cloudflare Turnstile --}}
<div aria-hidden="true" style="position:absolute!important;left:-10000px!important;top:auto;width:1px;height:1px;overflow:hidden;">
    <label for="{{ \App\Support\SpamGuard::HONEYPOT }}_{{ $hpId ?? 'f' }}">Leave this field empty</label>
    <input type="text" id="{{ \App\Support\SpamGuard::HONEYPOT }}_{{ $hpId ?? 'f' }}" name="{{ \App\Support\SpamGuard::HONEYPOT }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="{{ \App\Support\SpamGuard::TOKEN }}" value="{{ \App\Support\SpamGuard::token() }}">
@if ($tsKey = \App\Support\SpamGuard::turnstileSiteKey())
    <div class="cf-turnstile" data-sitekey="{{ $tsKey }}" data-theme="{{ $tsTheme ?? 'light' }}" data-size="flexible"></div>
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
@error('spam')
    <p class="text-sm text-red-600 font-medium" role="alert">{{ $message }}</p>
@enderror
