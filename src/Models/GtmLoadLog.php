<?php

namespace HadiAbedzadeh\GtmLoadLogger\Models;

use Illuminate\Database\Eloquent\Model;

class GtmLoadLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'noscript_enabled' => 'boolean',
    ];

    public function getTable(): string
    {
        return config('gtm-load-logger.table', 'gtm_load_logs');
    }
}
