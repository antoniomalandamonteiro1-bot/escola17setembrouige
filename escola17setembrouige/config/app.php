<?php
declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Colégio 17 de Setembro'),
    'env' => env('APP_ENV', 'local'),
    'debug' => filter_var(env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim((string) env('APP_URL', 'http://localhost/Escola17Setembro-V2/public'), '/'),
    'jwt_secret' => (string) env('JWT_SECRET', 'colegio17_secret_default'),
    'jwt_ttl' => (int) env('JWT_TTL', 86400),
];
