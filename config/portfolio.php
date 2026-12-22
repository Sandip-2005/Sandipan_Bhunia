<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Gateway Credentials
    |--------------------------------------------------------------------------
    | Set ADMIN_USER and ADMIN_PASS in your environment (.env / Render Env Vars).
    | Stored via config so `php artisan config:cache` works safely in production.
    */
    'admin_user' => env('ADMIN_USER'),
    'admin_pass' => env('ADMIN_PASS'),
];
