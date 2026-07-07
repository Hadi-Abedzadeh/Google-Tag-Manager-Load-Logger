@if(config('gtm-load-logger.enabled') && config('gtm-load-logger.gtm_id'))
<!-- Google Tag Manager Load Logger -->
<script>
(function (w, d, s, l, i) {
    var LOAD_TIMEOUT = {{ (int) config('gtm-load-logger.timeout', 7000) }};
    var status = 'pending';
    var timeoutId;
    var logUrl = @json(route('gtm-load-logger.log'));

    w[l] = w[l] || [];
    w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
    });

    var f = d.getElementsByTagName(s)[0];
    var j = d.createElement(s);
    var dl = l !== 'dataLayer' ? '&l=' + l : '';

    j.async = true;
    j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;

    function sendLog(type, reason) {
        if (status !== 'pending') {
            return;
        }

        status = type;
        clearTimeout(timeoutId);

        fetch(logUrl, {
            method: 'POST',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({
                status: type,
                reason: reason,
                gtm_id: i,
                page_url: window.location.href,
                user_agent: navigator.userAgent,
                noscript_enabled: false
            })
        }).catch(function () {});
    }

    j.onload = function () {
        setTimeout(function () {
            if (w.google_tag_manager && w.google_tag_manager[i]) {
                sendLog('success', 'GTM loaded and initialized successfully');
            } else {
                sendLog('partial', 'GTM script loaded but initialization failed');
            }
        }, 150);
    };

    j.onerror = function () {
        sendLog('error', 'Network/DNS/AdBlock blocked GTM script');
    };

    timeoutId = setTimeout(function () {
        if (status === 'pending') {
            sendLog('timeout', 'GTM loading timeout after ' + LOAD_TIMEOUT + 'ms');
        }
    }, LOAD_TIMEOUT);

    f.parentNode.insertBefore(j, f);
})(window, document, 'script', @json(config('gtm-load-logger.data_layer', 'dataLayer')), @json(config('gtm-load-logger.gtm_id')));
</script>
<!-- End Google Tag Manager Load Logger -->
@endif
