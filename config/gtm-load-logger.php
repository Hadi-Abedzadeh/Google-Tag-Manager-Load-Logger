<?php

return [
    'gtm_id' => env('GTM_LOAD_LOGGER_ID', env('GTM_ID')),
    'data_layer' => env('GTM_LOAD_LOGGER_DATA_LAYER', 'dataLayer'),
    'timeout' => (int) env('GTM_LOAD_LOGGER_TIMEOUT', 7000),
    'enabled' => (bool) env('GTM_LOAD_LOGGER_ENABLED', true),
    'table' => env('GTM_LOAD_LOGGER_TABLE', 'gtm_load_logs'),

    'routes' => [
        'enabled' => (bool) env('GTM_LOAD_LOGGER_ROUTES_ENABLED', true),
        'prefix' => env('GTM_LOAD_LOGGER_ROUTE_PREFIX', 'gtm-load-logger'),
        'middleware' => ['web'],
    ],
];
