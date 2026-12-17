<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Beyond Borders Official Compliance & Transactional Mailboxes
    |--------------------------------------------------------------------------
    | Internal copies are ALWAYS sent via hidden BCC (never visible CC)
    | to protect customer PII and prevent internal mailbox exposure.
    */
    'mailboxes' => [
        'info' => env('BB_MAIL_INFO', 'info@beyondbordersite.com'),
        'sales' => env('BB_MAIL_SALES', 'sales@beyondbordersite.com'),
        'operations' => env('BB_MAIL_OPERATIONS', 'operations@beyondbordersite.com'),
        'support' => env('BB_MAIL_SUPPORT', 'support@beyondbordersite.com'),
        'admin' => env('BB_MAIL_ADMIN', 'admin@beyondbordersite.com'),
    ],

    'company' => [
        'name' => 'Beyond Borders Travel Agency PTY LTD',
        'registration' => 'BW000660606',
        'address' => 'Itowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone, Republic of Botswana',
        'phone' => '+267 7441 2898',
        'timezone' => 'Africa/Gaborone',
        'timezone_label' => 'CAT (UTC+2)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Mode
    |--------------------------------------------------------------------------
    | In production (GCP Cloud Run + Redis/Tasks), set BB_MAIL_QUEUE=true.
    */
    'queue_enabled' => env('BB_MAIL_QUEUE', false),
];
