@if(config('gtm-load-logger.enabled') && config('gtm-load-logger.gtm_id'))
<!-- Google Tag Manager noscript fallback -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id={{ config('gtm-load-logger.gtm_id') }}"
            height="0"
            width="0"
            style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager noscript fallback -->
@endif
