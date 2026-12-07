<?php

use Bretto36\CspReporting\Http\Controllers\CspReportingController;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

$route = config('csp-reporting.route', []);

Route::group(Arr::except($route, 'uri'), function () use ($route) {
    Route::post($route['uri'] ?? '/report', CspReportingController::class)->name('csp-reporting.report');
});
