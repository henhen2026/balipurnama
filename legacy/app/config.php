<?php
/**
 * Application configuration.
 * Values can be overridden through the .env file.
 */
return [
    'app' => [
        'name'    => env('APP_NAME', 'Bali Purnama 99'),
        'env'     => env('APP_ENV', 'production'),
        'debug'   => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
        'url'     => rtrim((string) env('APP_URL', ''), '/'),
        'timezone'=> 'Asia/Makassar',
    ],
    'db' => [
        'driver'       => env('DB_DRIVER', 'sqlite'),
        'sqlite_path'  => env('DB_SQLITE_PATH', 'storage/database.sqlite'),
        'host'         => env('DB_HOST', '127.0.0.1'),
        'port'         => env('DB_PORT', '3306'),
        'database'     => env('DB_DATABASE', 'balipurnama99'),
        'username'     => env('DB_USERNAME', 'root'),
        'password'     => env('DB_PASSWORD', ''),
    ],
    'session' => [
        'name'     => 'bp99_session',
        'lifetime' => 7200,
    ],
    'uploads' => [
        'max_size' => 5 * 1024 * 1024,
        'images'   => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
        'documents'=> ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
    ],
    'whatsapp' => env('WA_NUMBER', '6281236733290'),
    'pagination' => 12,
];
