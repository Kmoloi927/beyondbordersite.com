<?php

return [
    /*
     * Section 18 Pre-Production Gate:
     * Keep false until Olympus Pay regulatory, safeguarding, and contractual sign-offs are complete.
     */
    'enabled' => (bool) env('OLYMPUS_PAY_ENABLED', false),

    'environment' => env('OLYMPUS_PAY_ENV', 'sandbox'),

    'base_url' => rtrim((string) env('OLYMPUS_PAY_BASE_URL', ''), '/'),

    'api_key' => env('OLYMPUS_PAY_API_KEY'),
    'api_secret' => env('OLYMPUS_PAY_API_SECRET'),
    'webhook_secret' => env('OLYMPUS_PAY_WEBHOOK_SECRET'),

    'timeout_seconds' => (int) env('OLYMPUS_PAY_TIMEOUT', 15),

    // Optional Mutual TLS (mTLS) client certificate paths when supported by Olympus Pay
    'mtls_cert' => env('OLYMPUS_PAY_MTLS_CERT'),
    'mtls_key' => env('OLYMPUS_PAY_MTLS_KEY'),

    // Maximum age (seconds) for a cached balance snapshot displayed in the PWA
    'balance_cache_ttl' => (int) env('OLYMPUS_PAY_BALANCE_CACHE_TTL', 10),
];
