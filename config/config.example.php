<?php
return [
    'environment' => 'production', // development only on your own machine
    'base_url' => 'http://localhost:8000', // no trailing slash; HTTPS in production
    'database' => [
        'dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=timpla;charset=utf8mb4',
        'username' => 'timpla',
        'password' => '', // set locally; never commit config.php
    ],
    'session_name' => 'timpla_session',
    'upload_max_bytes' => 8 * 1024 * 1024,
    'upload_max_dimension' => 6000,
    'upload_max_pixels' => 20000000,
];
