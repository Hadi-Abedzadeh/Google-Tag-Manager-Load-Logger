# Google Tag Manager Load Logger (Laravel)

Log the real loading status of Google Tag Manager (GTM) directly into your database.

This implementation helps you detect when GTM:

- loads successfully
- fails due to network / DNS / adblock
- times out
- partially loads

It is especially useful for debugging analytics issues in countries where GTM may be blocked or unstable.

---

# Features

- Detects GTM load success
- Detects network / DNS / AdBlock failures
- Detects timeout failures
- Detects partial initialization
- Logs data into database
- Works with Laravel API route
- Captures useful debugging data:
  - GTM ID
  - page URL
  - user agent
  - visitor IP
  - reason for failure

---

# Installation

## 1. Add Script to `<head>`

Place this script inside your Blade layout head.

```javascript
<!-- Google Tag Manager with DB logging -->
<script>
(function (w, d, s, l, i) {

    var LOAD_TIMEOUT = 7000;
    var status = 'pending';
    var timeoutId;

    var logUrl = "{{ route('googleLog') }}";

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

        if (status !== 'pending') return;
        status = type;

        clearTimeout(timeoutId);

        fetch(logUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                status: type,
                reason: reason,
                gtm_id: i,
                url: window.location.href,
                user_agent: navigator.userAgent
            })
        }).catch(function () {});
    }

    j.onload = function () {
        setTimeout(function () {
            if (w.google_tag_manager && w.google_tag_manager[i]) {
                sendLog('success', 'GTM loaded successfully');
            } else {
                sendLog('error', 'Script loaded but GTM not initialized');
            }
        }, 150);
    };

    j.onerror = function () {
        sendLog('error', 'Network/DNS/AdBlock blocked GTM');
    };

    timeoutId = setTimeout(function () {
        sendLog('timeout', 'GTM load timeout after ' + LOAD_TIMEOUT + 'ms');
    }, LOAD_TIMEOUT);

    f.parentNode.insertBefore(j, f);

})(window, document, 'script', 'dataLayer', 'GTM-W8W7BWH');
</script>
```

---

## 2. Add Script to `<body>`

Place this script immediately after <body>.

```javascript
<!-- Google Tag Manager -->
<script>
(function (w, d, s, l, i) {

    var LOAD_TIMEOUT = 7000;
    var status = 'pending';

    var logUrl = "{{ route('googleLog') }}";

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

        fetch(logUrl, {
            method: 'POST',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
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

                sendLog(
                    'success',
                    'GTM loaded and initialized successfully'
                );

            } else {

                sendLog(
                    'partial',
                    'GTM script loaded but initialization failed'
                );

            }

        }, 150);
    };

    j.onerror = function () {

        sendLog(
            'error',
            'Network/DNS/AdBlock blocked GTM script'
        );
    };

    setTimeout(function () {

        if (status === 'pending') {

            sendLog(
                'timeout',
                'GTM loading timeout after ' + LOAD_TIMEOUT + 'ms'
            );

        }

    }, LOAD_TIMEOUT);

    f.parentNode.insertBefore(j, f);

})(window, document, 'script', 'dataLayer', 'GTM-W8W7BWH');
</script>
<!-- End Google Tag Manager -->
```

---

# Routes

Add in routes/api.php

```php
Route::post('/google-log', [GoogleLogController::class, 'store'])->name('googleLog');
Route::get('/google-log', [GoogleLogController::class, 'store']);
```

---

# Controller

app/Http/Controllers/Api/GoogleLogController.php

```php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoogleLogController extends Controller
{
    public function store(Request $request)
    {
        DB::table('google_logs')->insert([
            'gtm_id'     => $request->gtm_id,
            'status'     => $request->status ?? 'unknown',
            'reason'     => $request->reason,
            'url'        => $request->page_url ?? $request->fullUrl(),
            'user_agent' => $request->userAgent(),
            'ip'         => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response('', 204);
    }
}
```
---
# SQL Structure
```sql
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE TABLE [dbo].[google_logs](
	[id] [bigint] IDENTITY(1,1) NOT NULL,
	[gtm_id] [nvarchar](50) NULL,
	[status] [nvarchar](20) NOT NULL,
	[reason] [nvarchar](max) NULL,
	[url] [nvarchar](max) NULL,
	[user_agent] [nvarchar](max) NULL,
	[ip] [varchar](45) NULL,
	[created_at] [datetime2](7) NOT NULL,
	[updated_at] [datetime2](7) NOT NULL,
PRIMARY KEY CLUSTERED 
(
	[id] ASC
)WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON, OPTIMIZE_FOR_SEQUENTIAL_KEY = OFF) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]
GO

ALTER TABLE [dbo].[google_logs] ADD  DEFAULT (sysdatetime()) FOR [created_at]
GO

ALTER TABLE [dbo].[google_logs] ADD  DEFAULT (sysdatetime()) FOR [updated_at]
GO
```
---

# Example SQL Analytics

```sql
SELECT 
COUNT(*) AS total,
SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) AS success,
SUM(CASE WHEN status <> 'success' OR status IS NULL THEN 1 ELSE 0 END) AS failed,
ROUND(100.0 * SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) / COUNT(*),2) AS success_percent,
ROUND(100.0 * SUM(CASE WHEN status <> 'success' OR status IS NULL THEN 1 ELSE 0 END) / COUNT(*),2) AS failed_percent
FROM google_logs;
```