<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Specify comma-separated proxy IP addresses / CIDRs (or "*" only when
    | deployed strictly behind a trusted reverse proxy that strips client
    | X-Forwarded-* headers). Leaving this null prevents IP spoofing against
    | rate limiters.
    |
    */

    'proxies' => env('TRUSTED_PROXIES'),

];
