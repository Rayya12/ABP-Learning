<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Aplikasi memakai autentikasi berbasis Bearer token (Sanctum personal
    | access token), bukan cookie. Karena tidak ada cookie yang dikirim,
    | kita boleh mengizinkan semua origin tanpa credentials. Ini membuat
    | Flutter Web (yang berjalan di port acak saat `flutter run -d chrome`)
    | bisa langsung memanggil API tanpa setup tambahan.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Bearer token tidak butuh credentials/cookie -> false agar '*' valid.
    'supports_credentials' => false,

];
