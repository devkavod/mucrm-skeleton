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

    // Proxies confiáveis (balanceador, Cloudflare, ingress). Só deles o motor aceita
    // X-Forwarded-For/Proto/Host: IP real do cliente, HTTPS e host. Aceita IP, CIDR,
    // 'private' (redes internas), 'cloudflare' ou '*'. Ex.: TRUSTED_PROXIES=cloudflare
    'trusted_proxies' => env('TRUSTED_PROXIES', ''),

    // Chave da aplicação: cifra os dados (crypt, cast encrypted) e assina os jobs da fila
    // e as URLs assinadas. O composer create-project gera uma automaticamente no .env; se
    // estiver vazia: php mucrm key:generate
    'app_key' => env('APP_KEY', ''),

    // Chaves anteriores, separadas por vírgula: só leem (decifram e conferem assinatura).
    // php mucrm key:rotate troca a app_key e põe a atual aqui. Ex.: APP_PREVIOUS_KEYS=4be2...,77aa...
    'previous_keys' => env('APP_PREVIOUS_KEYS', ''),

    // local ou production. Em produção, desligue o debug.
    'environment' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),

    'timezone' => env('APP_TIMEZONE', 'America/Sao_Paulo'),

    // Idioma das frases do motor (validação, páginas de erro). Sem estas chaves, pt_BR.
    'locale' => env('APP_LOCALE', 'pt_BR'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'pt_BR'),

    // Log. driver: file (storage/logs/mucrm.log), daily (um arquivo por dia, apagando os
    // de mais de 'days' dias) ou stderr (contêiner). format: line ou json (Datadog, ELK,
    // Loki). level: o mínimo gravado (debug, info, notice, warning, error, critical,
    // alert, emergency). Toda linha leva request_id, trace_id e user_id.
    'log' => [
        'driver' => env('LOG_DRIVER', 'file'),
        'level' => env('LOG_LEVEL', 'debug'),
        'format' => env('LOG_FORMAT', 'line'),
        'days' => 14,

        // Chaves do contexto gravadas como *** (basta conter: password pega new_password).
        'redact' => ['password', 'passwd', 'secret', 'token', 'authorization', 'cookie', 'api_key', 'apikey', 'cpf', 'card', 'cvv'],

        // Exceções (report() e as não capturadas): a mesma é relatada uma vez por janela.
        // report_to envia também por HTTP: DSN do Sentry ou URL de um webhook (JSON).
        'dedupe_seconds' => 60,
        'report_to' => env('LOG_REPORT_TO', ''),
        'dont_report' => [],
    ],

    // Drivers de estado. file/native/database = um processo; redis = vários (php mucrm docker).
    'cache' => [
        'default' => env('CACHE_DRIVER', 'file'),
        'redis' => env('CACHE_REDIS', 'default'),
    ],
    'session' => [
        'driver' => env('SESSION_DRIVER', 'native'),
        'redis' => env('SESSION_REDIS', 'default'),
        // Minutos: parada (sem nenhum acesso) e no total desde o login. 0 = sem limite.
        'idle_minutes' => env('SESSION_IDLE_MINUTES', 120),
        'absolute_minutes' => env('SESSION_ABSOLUTE_MINUTES', 0),
    ],
    'queue' => [
        'default' => env('QUEUE_DRIVER', 'database'),
        'redis' => env('QUEUE_REDIS', 'default'),
    ],
    'redis' => [
        'default' => [
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'port' => env('REDIS_PORT', 6379),
            'password' => env('REDIS_PASSWORD', null),
            'database' => env('REDIS_DB', 0),
        ],
    ],

    'database' => [
        // mysql, sqlsrv, dblib ou pgsql
        'default' => env('DB_CONNECTION', 'mysql'),
        'lock_timeout_ms' => 8000,
        'query_timeout_seconds' => 30,

        // Apelido gravado em *_type das relações polimórficas => classe do model.
        // Defina antes do primeiro registro: trocar depois exige atualizar a coluna.
        'morph_map' => [],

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
                // Vazio: padrão do driver ODBC (o 18 criptografa e confere o certificado).
                // encrypt: true, false ou 'strict'. trust_server_certificate=true aceita
                // certificado autoassinado (só em desenvolvimento e teste).
                'encrypt' => env('DB_ENCRYPT', ''),
                'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', ''),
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

        // Outros bancos no mesmo site (ex.: o SQL Server do ERP). Use com
        // DB::connection('erp') ou protected ?string $connection = 'erp' no model.
        'connections' => [
            // 'erp' => [
            //     'driver' => 'sqlsrv',
            //     'host' => env('ERP_DB_HOST', ''),
            //     'port' => env('ERP_DB_PORT', '1433'),
            //     'database' => env('ERP_DB_DATABASE', ''),
            //     'username' => env('ERP_DB_USERNAME', ''),
            //     'password' => env('ERP_DB_PASSWORD', ''),
            // ],
        ],
    ],

    'mail' => [
        // smtp, log (só grava no log: desenvolvimento e homologação), array (memória) ou http
        'driver' => env('MAIL_DRIVER', 'smtp'),
        // Fila usada por mailer::queue()
        'queue' => 'default',
        'scheme' => env('MAIL_SCHEME', 'tls'),
        'host' => env('MAIL_HOST', ''),
        'port' => env('MAIL_PORT', 587),
        'username' => env('MAIL_USERNAME', ''),
        'password' => env('MAIL_PASSWORD', ''),
        'from' => [
            'address' => env('MAIL_FROM_ADDRESS', ''),
            'name' => env('MAIL_FROM_NAME', 'MUCRM'),
        ],
        // driver http: API do Postmark, Resend ou SES, sem SDK
        'http' => [
            'provider' => env('MAIL_HTTP_PROVIDER', 'postmark'),
            'token' => env('MAIL_HTTP_TOKEN', ''),
            'key' => env('MAIL_SES_KEY', ''),
            'secret' => env('MAIL_SES_SECRET', ''),
            'region' => env('MAIL_SES_REGION', 'us-east-1'),
        ],
    ],

    // Trilha de auditoria (trait auditable). A tabela vem de: php mucrm publish:audits
    'audit' => [
        // Banco da tabela audits; null = o padrão
        'connection' => null,
        // O model:prune apaga as auditorias mais velhas que isso (dias); null = guarda sempre
        'retention_days' => null,
    ],

    // Retenção (trait prunable): o cron:run põe o model:prune na fila neste horário
    // quando há model para podar. null desliga.
    'prune' => [
        'schedule' => '0 3 * * *',
    ],

    // WebSocket: avisos na tela sem recarregar. Precisa do php mucrm websocket:serve rodando
    // (no servidor, com Supervisor ou systemd). Documentação: mail/websocket.
    'websocket' => [
        'enabled' => env('WEBSOCKET_ENABLED', false),
        // Onde o servidor escuta: só dentro da máquina; o Nginx ou o Apache repassa o /ws
        'host' => env('WEBSOCKET_HOST', '127.0.0.1'),
        'port' => env('WEBSOCKET_PORT', 8090),
        // Endereço para o navegador. Vazio: ws://localhost:8090/ws em local e /ws do site em produção
        'url' => env('WEBSOCKET_URL', ''),
        // Sites que podem conectar, separados por vírgula. Vazio: qualquer um (a pessoa ainda precisa do login)
        'allowed_origins' => env('WEBSOCKET_ALLOWED_ORIGINS', ''),
    ],

    // GET /up: o balanceador e o monitor de uptime. Checagens do projeto em app/health.php.
    // GET /up?detail=1 mostra mensagem, tempo e números; pede o HEALTH_TOKEN.
    'health' => [
        // database, cache (só com Redis), queue, storage, disk e websocket (só se estiver ligado)
        'checks' => ['database', 'cache', 'queue', 'storage', 'disk', 'websocket'],
        'token' => env('HEALTH_TOKEN', ''),
        // Job pronto esperando mais que isso (segundos) deixa a fila em alerta; 0 desliga
        'queue_max_delay_seconds' => 300,
        // Menos que isso livre no disco do storage (MB) deixa o disco em alerta
        'disk_min_free_mb' => 500,
    ],

    // GET /metrics para o Prometheus: latência por rota, banco, jobs e atraso da fila.
    // Desligado por padrão; ligado, pede o METRICS_TOKEN (Authorization: Bearer).
    'metrics' => [
        'enabled' => env('METRICS_ENABLED', false),
        'token' => env('METRICS_TOKEN', ''),
        // Prefixo das métricas e limites (ms) dos baldes de tempo
        'prefix' => 'mucrm_',
        'buckets' => [5, 10, 25, 50, 100, 250, 500, 1000, 2500, 5000, 10000],
    ],

    // Webhooks. Saída (canal webhook): tentativas pela fila e espera entre elas (segundos).
    // Entrada: um remetente por nome, usado na rota com ->middleware('webhook.signature:nome').
    'webhooks' => [
        'tries' => 5,
        'backoff' => [30, 120, 600, 3600],
        'timeout' => 10,
        // true: os webhooks de saída também podem ir para a rede interna (sistemas da empresa).
        'allow_internal' => false,
        'incoming' => [
            // 'pagamentos' => ['secret' => env('WEBHOOK_PAGAMENTOS_SECRET', ''), 'tolerance' => 300],
        ],
    ],
];
