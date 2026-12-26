# Segurança

## Como reportar uma falha

Não abra uma issue pública: ela mostra a falha para todo mundo antes da correção.

- Falha no motor (rotas, login, banco, filas, CLI `php mucrm`): use **Report a vulnerability** no
  [repositório do framework](https://github.com/devkavod/mucrm-framework/security/advisories/new).
- Falha nos arquivos do projeto inicial (config, `.htaccess`, handlers, middlewares): use **Report a vulnerability** na aba
  [Security](https://github.com/devkavod/mucrm-skeleton/security/advisories/new) deste repositório.

Conte a versão (`php mucrm about` mostra), o que a falha permite fazer e os passos para reproduzir.

Os prazos de resposta e as versões suportadas são os do framework:
[SECURITY.md](https://github.com/devkavod/mucrm-framework/blob/main/SECURITY.md).
