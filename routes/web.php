<?php

use Farabi\GtmLoadLogger\Http\Controllers\GtmLoadLogController;
use Illuminate\Support\Facades\Route;

Route::post('/log', [GtmLoadLogController::class, 'store'])->name('gtm-load-logger.log');
Route::get('/log', [GtmLoadLogController::class, 'store']);
