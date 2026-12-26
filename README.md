<p align="center">
  <a href="https://mucrm.com.br">
    <img src="https://cdn.mucrm.com.br/logo-oficial.png" alt="MUCRM" width="421">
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
- Apache com `mod_rewrite` ou nginx (o domínio aponta para `public/`)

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

Ao final da criação, o Composer copia o `.env.example` para `.env` e roda
`php mucrm key:generate`, que grava uma `APP_KEY` aleatória no `.env`.

## Primeiros passos

1. Configure o banco, a URL e o e-mail no `.env` (o `config/system.php` lê de lá com `env()`).
   Cache, sessão e fila já vêm prontos em arquivo e banco. Para usar Redis, troque
   `CACHE_DRIVER`, `SESSION_DRIVER` e `QUEUE_DRIVER` para `redis` e ajuste os `REDIS_*`.
   O e-mail nasce em `MAIL_DRIVER=log`: a mensagem vai para `storage/logs`, sem enviar.
2. Crie as tabelas (com `--seed`, grava também os dados de `database/seeders`):

   ```bash
   php mucrm migrate
   ```

3. Rode o servidor de desenvolvimento:

   ```bash
   php mucrm serve        # http://127.0.0.1:8000
   ```

   Ou sirva pelo Apache (ex.: XAMPP em `http://localhost/meu-projeto`): o `.htaccess` da
   raiz manda tudo para `public/`.

## Servidor web

A raiz do site é a pasta `public/`, como no Laravel: só ela fica acessível pelo navegador.
Em produção, aponte o domínio para `public/`. No nginx, a configuração padrão de Laravel
dos painéis de VPS já serve:

```nginx
root /var/www/meu-projeto/public;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

Em hospedagem compartilhada que não deixa trocar a pasta do domínio, envie o projeto
inteiro: o `.htaccess` da raiz manda todos os pedidos para `public/`.

## Frontend com Inertia (Vue ou React)

O projeto nasce na stack `php`: views `.mucrm.php` em `themes/default/`, sem nenhuma
etapa de build. A stack fica em `config/system.php` (`'stack' => 'php'`).

Quem cria com `mucrm new meu-projeto --vue` (ou `--react`) já recebe tudo pronto: rode só o
`npm install` e o `npm run dev` (requer Node.js 20.19+ ou 22.12+).

Se o projeto nasceu em PHP e agora vai ter páginas em Vue ou React, publique o Inertia no
tema ativo:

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

O mesmo projeto pode ter mais de uma stack, por exemplo para vender o sistema em Vue e em
React. O `publish:stack` acrescenta as pastas a um tema, sem mudar a stack em uso:

```bash
php mucrm publish:stack --vue --react                      # no tema ativo
php mucrm publish:stack --react --theme=premium            # em outro tema
php mucrm publish:stack --react --theme=premium --activate # passa a usar o novo
```

No handler, devolva a página com as props:

```php
return inertia('customers/Index', ['customers' => customer::all()]);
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

As rotas nomeadas chegam sozinhas ao JavaScript: `to('customers.show', { slug })`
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
  permissions.php         Quem pode o quê: can('product.edit', $product)
bootstrap/
  app.php                 Inicializa o kernel
  helpers.php             Funções globais da aplicação
config/
  app.php                 Nome do site (APP_NAME)
  system.php              Tema, stack, banco, app_key, e-mail e ambiente (lidos do .env)
  storage.php             Discos dos uploads: public, private e s3 (FILESYSTEM_DISK)
.env                      Configuração desta máquina, fora do Git (.env.example vai no Git)
database/migrations/      Migrations (usuários, fila, tokens de API e "continuar conectado")
database/seeders/         Seeders (php mucrm db:seed roda o database_seeder)
public/                   Raiz do site: index.php e arquivos estáticos (src('images/icon.png'))
routes/
  web.php                 Rotas web
  api.php                 Rotas de API (prefixo /api, sem CSRF)
storage/                  Logs, cache e arquivos gerados (não versionados)
themes/default/           Views e layouts (*.mucrm.php) da stack php
mucrm                     Linha de comando
```

O namespace `MUCRM\` aponta para `app/` (PSR-4). O engine usa `MUCRM\engine\` e fica em
`vendor/devkavod/mucrm-framework`.

## Testes

```bash
composer test
```

Os testes ficam em `tests/feature` e `tests/unit` (`php mucrm make:test nome`). Os que usam
banco leem o `.env.testing`: crie o banco dele antes. O PHPUnit instalado roda em todas as
versões de PHP suportadas, do 8.1 ao 8.5.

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

- No servidor, crie o `.env` (`cp .env.example .env`) com `APP_ENV=production`,
  `APP_DEBUG=false` e os dados do banco. O `.env` nunca vai para o Git.
- Preencha a `APP_URL` (ex.: `https://www.empresa.com.br`): sem ela, os links de senha e de
  confirmação de e-mail são recusados em produção.
- Troque `MAIL_DRIVER=log` por `smtp` ou `http`; com `log`, nenhum e-mail sai.
- Confira se a `APP_KEY` foi gerada (64 caracteres). Se estiver vazia, rode
  `php mucrm key:generate`.
- Rode `php mucrm cache:compile` (depois de mudar o `.env`, `php mucrm cache:clear`).
- Deploy por releases (pasta `current`): marque o `.env` como arquivo compartilhado, junto
  com `storage/` e `public/uploads/`, e rode a cada release:

  ```bash
  composer install --no-dev --optimize-autoloader
  php mucrm migrate --force
  ```

- Depois do deploy, `php mucrm about` mostra o que está errado (banco, `.env`, pastas) e
  `https://seusite/up` responde 200 com o site e o banco no ar (bom para o monitor de uptime).

## Atualizando o framework

```bash
composer update devkavod/mucrm-framework
```

As mudanças de cada versão estão no [CHANGELOG do framework](https://github.com/devkavod/mucrm-framework/blob/main/CHANGELOG.md).

## Documentação

A documentação completa está em [mucrm.com.br/docs](https://mucrm.com.br/docs).

## Licença

MIT. Veja [LICENSE](LICENSE).
