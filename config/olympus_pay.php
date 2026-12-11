<?php

return [
    /*
     * Section 18 Pre-Production Gate:
     * Keep false until NBFIRA / Bank of Botswana licence & Olympus Pay live sign-offs are complete.
     * In local/staging with olp_test_ keys, set OLYMPUS_PAY_ENABLED=true to run the sandbox test suite.
     */
    'enabled' => (bool) env('OLYMPUS_PAY_ENABLED', false),

    'base_url' => rtrim((string) env('OLYMPUS_API_BASE', 'https://merchant.olympuspay.co/api/v1'), '/'),

    'api_version' => (string) env('OLYMPUS_API_VERSION', '2026-11-20'),

    // Primary server-side key (olp_test_... for sandbox, olp_live_... for production)
    'api_key' => env('OLYMPUS_API_KEY'),

    // Dedicated read-only key (balances:read, ledger:read, wallets:read) for mirror sync jobs
    'mirror_key' => env('OLYMPUS_MIRROR_KEY', env('OLYMPUS_API_KEY')),

    // Endpoint signing secret (whsec_...) returned once on POST /webhooks
    'webhook_secret' => env('OLYMPUS_WEBHOOK_SECRET'),

    'webhook_tolerance_seconds' => (int) env('OLYMPUS_WEBHOOK_TOLERANCE', 300),
    'webhook_max_bytes' => 262144, // 256 KB max per Olympus Pay spec

    'timeout_seconds' => (int) env('OLYMPUS_PAY_TIMEOUT', 15),
    'default_currency' => strtoupper((string) env('OLYMPUS_DEFAULT_CURRENCY', 'BWP')),
];
