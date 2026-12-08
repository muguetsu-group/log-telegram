<?php

namespace Doublefront\LogTelegram\Support;

use Doublefront\LogTelegram\Logging\LogTelegramHandler;
use Doublefront\LogTelegram\Logging\LogTelegramSnapshot;
use Doublefront\LogTelegram\Models\LogTelegramSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class LogTelegram
{
    public const CACHE_KEY = 'log-telegram-settings';

    public static function snapshot(): ?LogTelegramSnapshot
    {
        try {
            if (! Schema::hasTable('log_telegram_settings')) {
                return null;
            }
        } catch (Throwable) {
            return null;
        }

        /** @var array{enabled: bool, botToken: string, chatId: string, minLevel: string, cooldownSeconds: int, appLabel: string} $cached */
        $cached = Cache::remember(self::CACHE_KEY, 30, function (): array {
            $row = LogTelegramSetting::query()->first();

            return [
                'enabled' => (bool) ($row?->enabled ?? false),
                'botToken' => (string) ($row?->bot_token ?? ''),
                'chatId' => (string) ($row?->chat_id ?? ''),
                'minLevel' => (string) ($row?->min_level ?: 'warning'),
                'cooldownSeconds' => (int) ($row?->cooldown_seconds ?: 300),
                'appLabel' => self::appLabel(),
            ];
        });

        return new LogTelegramSnapshot(
            $cached['enabled'],
            $cached['botToken'],
            $cached['chatId'],
            $cached['minLevel'],
            $cached['cooldownSeconds'],
            $cached['appLabel'],
        );
    }

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function appLabel(): string
    {
        $name = (string) config('app.name', 'app');

        return $name !== '' ? $name : 'app';
    }

    public static function tapStack(): void
    {
        $channels = config('logging.channels.stack.channels', []);

        if (! is_array($channels)) {
            $channels = [];
        }

        if (! in_array('log-telegram', $channels, true)) {
            $channels[] = 'log-telegram';
        }

        config([
            'logging.channels.stack.channels' => $channels,
            'logging.channels.log-telegram' => [
                'driver' => 'monolog',
                'handler' => LogTelegramHandler::class,
                'level' => 'debug',
            ],
        ]);
    }
}
