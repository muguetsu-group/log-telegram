<?php

namespace Doublefront\LogTelegram\Logging;

final class LogTelegramGate
{
    public static function armed(bool $enabled, string $botToken, string $chatId): bool
    {
        return $enabled && $botToken !== '' && $chatId !== '';
    }

    public static function meetsLevel(string $minLevel, string $recordLevel): bool
    {
        $order = [
            'DEBUG' => 100,
            'INFO' => 200,
            'NOTICE' => 250,
            'WARNING' => 300,
            'ERROR' => 400,
            'CRITICAL' => 500,
            'ALERT' => 550,
            'EMERGENCY' => 600,
        ];

        $min = $order[strtoupper($minLevel)] ?? 300;
        $record = $order[strtoupper($recordLevel)] ?? 0;

        return $record >= $min;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public static function skipInternal(array $context): bool
    {
        return (bool) ($context['_log_telegram'] ?? false);
    }
}
