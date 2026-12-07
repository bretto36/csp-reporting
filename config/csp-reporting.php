<?php

return [
    'enabled' => env('CSP_REPORTING_ENABLED', false),

    'route' => [
        'uri'        => env('CSP_REPORTING_URI', '/report'),
        'prefix'     => 'csp-reporting',
        'middleware' => ['web'],
    ],
];
