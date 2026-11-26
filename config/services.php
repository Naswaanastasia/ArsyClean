
<?php

return [

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    ],

    'supabase' => [
    'url' => env('SUPABASE_URL'),
    'key' => env('SUPABASE_KEY'),
    'secret_key' => env('SUPABASE_SECRET_ACCESS_KEY'),
    'bucket' => env('SUPABASE_BUCKET', 'bukti-pembayaran'),
],
];
