# Changelog

As mudanças do MUCRM Skeleton ficam registradas aqui, no formato do
[Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/) e com o
[Versionamento Semântico](https://semver.org/lang/pt-BR/). As do motor estão no
[CHANGELOG do framework](https://github.com/devkavod/mucrm-framework/blob/main/CHANGELOG.md).

## [2.6.3] - 2026-12-26

### Corrigido

- O título e a descrição da página não mostram mais `&amp;` no lugar de `&`.
- A troca de idioma usa `to('home')`, como o resto do projeto.
- O projeto instala no PHP 8.1. O `composer.lock` prendia um PHPUnit que só roda no 8.2; agora
  traz o PHPUnit 10.5, que roda do 8.1 ao 8.5.

### Alterado

- O `.env.example` começa com `MAIL_DRIVER=log`: num projeto novo, "esqueci a senha" e a
  confirmação de e-mail funcionam sem servidor de e-mail. Em produção, use `smtp` ou `http`.
- O `.env.example` avisa que a `APP_URL` é obrigatória em produção e mostra, comentadas, as
  chaves opcionais (`APP_PREVIOUS_KEYS`, `TRUSTED_PROXIES`, `LOG_DRIVER`, `HEALTH_TOKEN`,
  `METRICS_*`).

### Adicionado

- Integração contínua: instalação, testes e build nas stacks PHP, Vue e React, do PHP 8.1 ao 8.5.
- `CHANGELOG.md`, `CONTRIBUTING.md`, `SECURITY.md` e modelos de issue e pull request. Esses
  arquivos são do repositório e não vão para os projetos criados.

Isto vale para projetos novos. Um projeto que já existe não muda com o `composer update`.

As versões até a 2.6.2 estão nas [tags](https://github.com/devkavod/mucrm-skeleton/tags).
