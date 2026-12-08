# log-telegram

Pacote Composer público `doublefront/log-telegram`. Não é um app: encaixa no painel de um Laravel e manda **aviso de plantão** (warning/error) para um grupo Telegram. Quem opera liga isso na tela, não no `.env`.

Consumidores típicos: Noscreen, Guaíra, Extrator, FF Motors.

## Como funciona

O `LogTelegramServiceProvider` registra rota `GET /log-telegram` (nome `log-telegram`), o Livewire do painel, views/traduções e a migration `log_telegram_settings`. No boot, `LogTelegram::tapStack()` coloca o canal Monolog `doublefronte-telegram` no stack de log do app.

Quando o plantão está ligado, um warning/error vira `SendTelegramLogJob`. Há cooldown (~5 min, configurável) no cache para não inundar o grupo. A mensagem vai em texto simples (sem HTML). Falha no Telegram não reloga no mesmo canal — evita loop. O token do bot fica criptografado na tabela; a tela nunca devolve o valor salvo.

O app host só precisa de item de menu se `Route::has('log-telegram')`. Config publicável: layout e middlewares. Zipball público no GitHub não exige PAT.

```
warning/error no Laravel
  → handler Monolog
  → job (cooldown)
  → grupo Telegram (BotFather + chat_id)
```

Ligar: criar bot → bot no grupo → `getUpdates` para o `chat.id` (grupos vêm com `-`) → salvar na tela → **Enviar teste**.

## Funcionalidades

- **Tela de plantão** — liga/desliga, token, `chat_id`, nível mínimo (warning ou error), cooldown.
- **Como fazer** — copy PT/EN no pacote; único link extra é o `getUpdates`.
- **Enviar teste** — prova o grupo sem esperar um erro real.
- **Gate** — não dispara se estiver desligado ou sem credencial.
- **Cooldown** — agrupa o ruído operacional.
- **Instalação** — `composer require` `dev-main` + `php artisan migrate`.
