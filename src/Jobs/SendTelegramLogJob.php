<?php

namespace Doublefront\LogTelegram\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendTelegramLogJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 15;

    public function __construct(
        public string $botToken,
        public string $chatId,
        public string $text,
    ) {
        $this->onQueue('default');
    }

    public function handle(): bool
    {
        return self::send($this->botToken, $this->chatId, $this->text);
    }

    public static function send(string $botToken, string $chatId, string $text): bool
    {
        try {
            $response = Http::timeout(5)
                ->asForm()
                ->post('https://api.telegram.org/bot'.$botToken.'/sendMessage', [
                    'chat_id' => $chatId,
                    'text' => $text,
                    'disable_web_page_preview' => true,
                ]);

            if ($response->successful() && (bool) $response->json('ok')) {
                return true;
            }

            Log::debug('log-telegram: send failed', [
                '_log_telegram' => true,
                'status' => $response->status(),
                'description' => $response->json('description'),
            ]);
        } catch (Throwable $exception) {
            Log::debug('log-telegram: send exception', [
                '_log_telegram' => true,
                'message' => $exception->getMessage(),
            ]);
        }

        return false;
    }
}
