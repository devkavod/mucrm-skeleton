<?php

/**
 * Configuração principal da aplicação. Leia com config('system.chave').
 *
 * O que muda de uma máquina para outra (chave, debug, banco, e-mail) vem do .env, com
 * env('NOME', padrão). O resto fica aqui, no Git.
 *
 * Documentação: https://mucrm.com.br/docs
 */

return [
    // Tema ativo (pasta em themes/).
    'theme' => env('APP_THEME', 'default'),

    // Stack das views: php (themes/{tema}/*.mucrm.php), vue ou react.
    // Escolhida ao criar o projeto; php mucrm publish:inertia vue (ou react) prepara o tema
    // e muda este valor.
    'stack' => 'php',

    // Domínio e URL pública (ex.: 'meusite.com' e 'https://meusite.com').
    'domain' => env('APP_DOMAIN', ''),
    'url' => env('APP_URL', ''),

    // Chave da aplicação: assina os jobs da fila. O composer create-project gera uma
    // automaticamente no .env; se estiver vazia: php mucrm key:generate
    'app_key' => env('APP_KEY', ''),

    // local ou production. Em produção, desligue o debug.
    'environment' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),

    'timezone' => env('APP_TIMEZONE', 'America/Sao_Paulo'),

    'database' => [
        // mysql, sqlsrv, dblib ou pgsql
        'default' => env('DB_CONNECTION', 'mysql'),
        'lock_timeout_ms' => 8000,
        'query_timeout_seconds' => 30,

        'mysql' => [
            'connection' => [
                'driver' => 'mysql',
                'host' => env('DB_HOST', '127.0.0.1'),
                'port' => env('DB_PORT', '3306'),
                'database' => env('DB_DATABASE', 'mucrm'),
                'username' => env('DB_USERNAME', 'root'),
                'password' => env('DB_PASSWORD', ''),
            ],
        ],

        'sqlsrv' => [
            'connection' => [
                'driver' => 'sqlsrv',
                'host' => env('DB_HOST', '127.0.0.1'),
                'port' => env('DB_PORT', '1433'),
                'database' => env('DB_DATABASE', 'mucrm'),
                'username' => env('DB_USERNAME', 'sa'),
                'password' => env('DB_PASSWORD', ''),
            ],
        ],

        'pgsql' => [
            'connection' => [
                'driver' => 'pgsql',
                'host' => env('DB_HOST', '127.0.0.1'),
                'port' => env('DB_PORT', '5432'),
                'database' => env('DB_DATABASE', 'mucrm'),
                'username' => env('DB_USERNAME', 'postgres'),
                'password' => env('DB_PASSWORD', ''),
            ],
        ],
    ],

    'mail' => [
        'mailer' => env('MAIL_MAILER', 'smtp'),
        'scheme' => env('MAIL_SCHEME', 'tls'),
        'host' => env('MAIL_HOST', ''),
        'port' => env('MAIL_PORT', 587),
        'username' => env('MAIL_USERNAME', ''),
        'password' => env('MAIL_PASSWORD', ''),
        'from' => [
            'address' => env('MAIL_FROM_ADDRESS', ''),
            'name' => env('MAIL_FROM_NAME', 'MUCRM'),
        ],
    ],
];
