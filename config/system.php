<?php

/**
 * Configuração principal da aplicação. Leia com config('system.chave').
 *
 * Documentação: https://mucrm.com.br/docs
 */

return [
    // Tema ativo (pasta em themes/).
    'theme' => 'default',

    // Stack das views: php (themes/{tema}/php/*.mucrm.php), vue ou react.
    // Vue/React: php mucrm publish:inertia vue (ou react) prepara o tema e muda este valor.
    'stack' => 'php',

    // Domínio e URL pública (ex.: 'meusite.com' e 'https://meusite.com').
    'domain' => '',
    'url' => '',

    // Chave da aplicação: assina os jobs da fila. O composer create-project gera uma
    // automaticamente; para gerar outra: php -r "echo bin2hex(random_bytes(32));"
    'app_key' => '',

    // local ou production. Em produção, desligue o debug.
    'environment' => 'local',
    'debug' => true,

    'timezone' => 'America/Sao_Paulo',

    'database' => [
        // mysql, sqlsrv, dblib ou pgsql
        'default' => 'mysql',
        'lock_timeout_ms' => 8000,
        'query_timeout_seconds' => 30,

        'mysql' => [
            'connection' => [
                'driver' => 'mysql',
                'host' => '127.0.0.1',
                'port' => '3306',
                'database' => 'mucrm',
                'username' => 'root',
                'password' => '',
            ],
        ],

        'sqlsrv' => [
            'connection' => [
                'driver' => 'sqlsrv',
                'host' => '127.0.0.1',
                'port' => '1433',
                'database' => 'mucrm',
                'username' => 'sa',
                'password' => '',
            ],
        ],

        'pgsql' => [
            'connection' => [
                'driver' => 'pgsql',
                'host' => '127.0.0.1',
                'port' => '5432',
                'database' => 'mucrm',
                'username' => 'postgres',
                'password' => '',
            ],
        ],
    ],

    'mail' => [
        'mailer' => 'smtp',
        'scheme' => 'tls',
        'host' => '',
        'port' => 587,
        'username' => '',
        'password' => '',
        'from' => [
            'address' => '',
            'name' => 'MUCRM',
        ],
    ],
];
