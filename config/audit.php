<?php

return [
    'system_secret' => env('AUDIT_SYSTEM_SECRET', env('APP_KEY')),
    'export_cipher' => env('AUDIT_EXPORT_CIPHER', 'AES-256-CBC'),
];
