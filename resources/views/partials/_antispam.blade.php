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
@if ($errors->any())
    <div class="form-errors rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[14px] text-red-700" role="alert" tabindex="-1">
        <p class="font-semibold">Your request was not sent yet. Please fix this and submit again:</p>
        <ul class="mt-1.5 list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
    @once
    <script>document.addEventListener('DOMContentLoaded',function(){var e=document.querySelector('.form-errors');if(e){e.scrollIntoView({block:'center'});e.focus({preventScroll:true});}});</script>
    @endonce
@endif
