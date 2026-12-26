# Como contribuir

Este repositório é só o projeto inicial. O motor fica no
[mucrm-framework](https://github.com/devkavod/mucrm-framework): bug em rota, ORM, fila ou comando
`php mucrm` é lá, e as regras de código são as do
[CONTRIBUTING do framework](https://github.com/devkavod/mucrm-framework/blob/main/CONTRIBUTING.md).

## Preparar o ambiente

```bash
git clone https://github.com/SEU-USUARIO/mucrm-skeleton.git
cd mucrm-skeleton
composer install
cp .env.example .env
php mucrm key:generate
composer test
```

Para testar com a sua cópia do framework, use um repositório `path` no `composer.json` (não
mande essa mudança no pull request):

```json
"repositories": [{ "type": "path", "url": "../mucrm-framework" }]
```

## O que conferir antes do pull request

- O projeto recém-criado abre sem configurar nada (`php mucrm serve`) e `composer test` passa.
- O `composer.lock` instala no PHP 8.1, a versão mínima: rode o `composer update` com o PHP 8.1.
- Chave nova no `config/` tem a sua linha no `.env.example`, quando muda de uma máquina para outra.
- A mudança aparece para quem usa? Escreva no [CHANGELOG.md](CHANGELOG.md).
- Falha de segurança não vira issue pública: veja o [SECURITY.md](SECURITY.md).

Ao enviar um pull request, você concorda que a contribuição seja distribuída sob a
[licença MIT](LICENSE) do projeto.
