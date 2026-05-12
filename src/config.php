<?php

declare(strict_types=1);

return [
    'database' => [
        'host' => getenv('PGHOST') ?: 'localhost',
        'port' => getenv('PGPORT') ?: '5432',
        'name' => getenv('PGDATABASE') ?: 'railway',
        'user' => getenv('PGUSER') ?: 'postgres',
        'password' => getenv('PGPASSWORD') ?: 'password',
    ],
    'server' => [
        'port' => getenv('PORT') ?: '8080',
        'base_url' => getenv('APP_BASE_URL') ?: sprintf('http://localhost:%s', getenv('PORT') ?: '8080'),
    ],
    'cors' => [
        'allowed_origins' => [
            'http://localhost:5173',
            'https://url-shortener-fe-production-b9a2.up.railway.app',
        ],
        'allowed_methods' => 'GET, POST, PUT, DELETE, OPTIONS',
        'allowed_headers' => 'Origin, Content-Type, Accept, Authorization, Access-Control-Allow-Origin, Access-Control-Request-Method, Access-Control-Request-Headers',
        'max_age' => '3600',
    ],
];
