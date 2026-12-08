# doublefront/log-telegram

Pacote Laravel: rota `GET /log-telegram` (nome `log-telegram`) com tutorial e configuração do grupo Telegram. Warning/error do app vão para o grupo quando a tela estiver ligada.

## Instalação

No `composer.json` do app:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/muguetsu-group/log-telegram"
        }
    ],
    "require": {
        "doublefront/log-telegram": "dev-main"
    }
}
```

```bash
composer update doublefront/log-telegram --no-install --no-scripts
php artisan migrate
```

Inclua um item de menu apontando para a rota `log-telegram` **somente se** `Route::has('log-telegram')`.

Opcional: publique `config/log-telegram.php` (`layout`, `route_middleware`, `permission_middleware`). Credenciais não vão para o `.env`.
