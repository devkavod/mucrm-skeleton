<?php

/**
 * Dados da aplicação usados nas views e no layout. Leia com config('app.chave').
 *
 * A URL do site é o APP_URL do .env (config('app.base_url') a calcula).
 *
 * Documentação: https://mucrm.com.br/docs
 */

return [
    'server' => [
        // Nome do site: título das páginas e app.name das páginas Vue/React.
        'name' => env('APP_NAME', 'MUCRM'),
    ],
];
