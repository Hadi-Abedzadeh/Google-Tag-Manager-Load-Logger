<?php

namespace HadiAbedzadeh\GtmLoadLogger\Http\Controllers;

use HadiAbedzadeh\GtmLoadLogger\Models\GtmLoadLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GtmLoadLogController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if (! config('gtm-load-logger.enabled', true)) {
            return response()->json(null, 204);
        }

        $validated = $request->validate([
            'gtm_id' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:20'],
            'reason' => ['nullable', 'string'],
            'url' => ['nullable', 'string'],
            'page_url' => ['nullable', 'string'],
            'user_agent' => ['nullable', 'string'],
            'noscript_enabled' => ['nullable', 'boolean'],
        ]);

        GtmLoadLog::query()->create([
            'gtm_id' => $validated['gtm_id'] ?? config('gtm-load-logger.gtm_id'),
            'status' => $validated['status'] ?? 'unknown',
            'reason' => $validated['reason'] ?? null,
            'url' => $validated['page_url'] ?? $validated['url'] ?? $request->fullUrl(),
            'user_agent' => $validated['user_agent'] ?? $request->userAgent(),
            'ip' => $request->ip(),
            'noscript_enabled' => (bool) ($validated['noscript_enabled'] ?? false),
        ]);

        return response()->json(null, 204);
    }
}
