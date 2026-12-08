<p align="center">
  <a href="https://mucrm.com.br">
    <img src="https://mucrm.com.br/logo.png" alt="MUCRM" width="220">
  </a>
</p>

# MUCRM Skeleton

Estrutura inicial de uma aplicação [MUCRM](https://mucrm.com.br). O engine não fica
neste repositório: ele vem do pacote [`devkavod/mucrm-framework`](https://packagist.org/packages/devkavod/mucrm-framework),
instalado pelo Composer em `vendor/`.

## Requisitos

- PHP 8.1 ou superior
- Composer 2
- Extensões PHP: `pdo`, `json`, `openssl`, `curl`
- Driver PDO do seu banco: `pdo_mysql`, `pdo_sqlsrv`, `pdo_dblib` ou `pdo_pgsql`
- Apache com `mod_rewrite` (ou outro servidor que envie tudo para `index.php`)

## Criando um projeto

Com o instalador global:

```bash
composer global require devkavod/mucrm-installer
mucrm new meu-projeto
```

Ou direto com o Composer:

```bash
composer create-project devkavod/mucrm-skeleton meu-projeto
```

Ao final da criação, o Composer roda `php mucrm key:generate`, que grava uma `app_key`
aleatória em `config/system.php`.

## Primeiros passos

1. Configure o banco, a URL e o e-mail em `config/system.php`.
2. Crie as tabelas (com `--seed`, grava também os dados de `database/seeders`):

   ```bash
   php mucrm migrate
   ```

3. Sirva a pasta do projeto pelo Apache com `mod_rewrite` (ex.: XAMPP). O `.htaccess`
   já envia as requisições para `index.php` e bloqueia as pastas internas. Funciona na raiz
   de um virtual host ou numa subpasta (`http://localhost/meu-projeto`).

   No nginx, use a mesma regra:

   ```nginx
   location / {
       try_files $uri $uri/ /index.php?route=$uri&$args;
   }
   ```

   O servidor embutido do PHP (`php -S`) não serve: o roteador lê o caminho do parâmetro
   `route`, que é preenchido pela regra de reescrita.

## Frontend com Inertia (Vue ou React)

O projeto nasce na stack `php`: views `.mucrm.php` em `themes/default/`, sem nenhuma
etapa de build. A stack fica em `config/system.php` (`'stack' => 'php'`). Para páginas em
Vue ou React, com navegação sem recarregar a página, publique o Inertia no tema ativo
(requer Node.js 20.19+ ou 22.12+):

```bash
php mucrm publish:inertia vue      # ou: php mucrm publish:inertia react
npm install
npm run dev                        # desenvolvimento; em produção: npm run build
```

O comando cria `themes/default/vue/` (ou `react/`) com o app, o layout e a página
`Welcome`, a root view `themes/default/app.mucrm.php`, o `vite.config.js` e o
`config/inertia.php`, e grava `'stack' => 'vue'` no `config/system.php`. Ele nunca
sobrescreve: se algum desses arquivos já existir, nada é criado. Também não instala nada:
confere o `package.json` e mostra o que falta. Não há middleware para registrar.

No handler, devolva a página com as props:

```php
return inertia('servers/Index', ['servers' => server::all()]);
```

O que toda página recebe (nome da loja, menu...) fica no `config/inertia.php`, em `shared`:

```php
'shared' => [
    'store' => fn () => ['name' => config('app.server.name')],
    'menu'  => fn () => category::menu(),
],
```

Sempre com `fn () =>`: o valor é calculado quando a página é montada, e não ao carregar o
config (em toda requisição, até no CLI, e congelado pelo `cache:compile` em produção).

O layout fica na própria página: `defineOptions({ layout: AppLayout })`. Para um cadastro,
`php mucrm make:handler Admin/Products --resource` cria o handler e uma página por tela
(`Index`, `Create` e `Edit`).

As rotas nomeadas chegam sozinhas ao JavaScript: `to('servers.show', { slug })`
funciona no Vue e no React sem declarar nada.

## Estrutura

```
app/
  http/
    data/                 Data objects (php mucrm make:data)
    middlewares/          Middlewares da aplicação
    web/handlers/         Handlers das rotas web
    handler.php           Handler base (layout e helpers de resposta)
  modules/                Módulos (rotas, handlers e views próprios)
  shared/
    jobs/                 Jobs da fila e do agendador
    models/               Models (php mucrm make:model)
bootstrap/
  app.php                 Inicializa o kernel
  helpers.php             Funções globais da aplicação
config/
  app.php                 Nome e URL base
  system.php              Banco, tema, app_key, e-mail e ambiente
database/migrations/      Migrations (usuários, fila e tokens de API)
database/seeders/         Seeders (php mucrm db:seed roda o database_seeder)
public/                   Arquivos estáticos (src('images/logo.png'))
routes/
  web.php                 Rotas web
  api.php                 Rotas de API (prefixo /api, sem CSRF)
storage/                  Logs, cache e arquivos gerados (não versionados)
themes/default/           Views e layouts (*.mucrm.php) da stack php
index.php                 Front controller
mucrm                     Linha de comando
```

O namespace `MUCRM\` aponta para `app/` (PSR-4). O engine usa `MUCRM\engine\` e fica em
`vendor/devkavod/mucrm-framework`.

## Linha de comando

```bash
php mucrm                          # Lista os comandos
php mucrm make:model post -m       # Model + migration
php mucrm make:handler Post        # Handler + view (ou página Vue/React, conforme a stack)
php mucrm make:page About          # Só a view (ou a página)
php mucrm migrate                  # Executa as migrations pendentes
php mucrm make:seeder brand        # Seeder em database/seeders
php mucrm db:seed                  # Grava os dados dos seeders
php mucrm migrate:refresh --seed   # Recria as tabelas e grava os dados de novo
php mucrm cache:compile            # Compila configurações e rotas (produção)
```

Para o agendador e a fila, configure o cron do servidor:

```cron
* * * * * cd /caminho/da/aplicacao && php mucrm cron:run && php mucrm jobs:run
```

## Antes de ir para produção

- Em `config/system.php`, use `'environment' => 'production'` e `'debug' => false`.
- Confira se a `app_key` foi gerada (64 caracteres). Se estiver vazia, rode
  `php mucrm key:generate`.
- Rode `php mucrm cache:compile`.
- Não versione `config/system.php` com senhas reais.

## Atualizando o framework

```bash
composer update devkavod/mucrm-framework
```

As mudanças de cada versão estão no [CHANGELOG do framework](https://github.com/devkavod/mucrm-framework/blob/main/CHANGELOG.md).

## Documentação

A documentação completa está em [mucrm.com.br/docs](https://mucrm.com.br/docs).

## Licença

MIT. Veja [LICENSE](LICENSE).
