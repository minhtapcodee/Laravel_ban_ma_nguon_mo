<?php
// config/payos.php

return [
    'client_id' => env('PAYOS_CLIENT_ID'),
    'api_key' => env('PAYOS_API_KEY'),
    'checksum_key' => env('PAYOS_CHECKSUM_KEY'),
    'webhook_secret' => env('PAYOS_WEBHOOK_SECRET'),
];
