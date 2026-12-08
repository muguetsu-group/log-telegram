<?php

namespace Doublefront\LogTelegram\Logging;

final class LogTelegramMessage
{
    public const MAX_LENGTH = 3500;

    public static function format(
        string $level,
        string $app,
        string $message,
        ?string $exceptionClass,
        ?string $file,
        ?int $line,
    ): string {
        $lines = [
            '['.strtoupper($level).'] '.$app,
            $message,
        ];

        if (is_string($exceptionClass) && $exceptionClass !== '') {
            $lines[] = $exceptionClass;
        }

        $location = self::relativeLocation($file, $line);
        if ($location !== null) {
            $lines[] = $location;
        }

        $text = implode("\n", array_filter($lines, static fn (string $line): bool => $line !== ''));

        if (strlen($text) <= self::MAX_LENGTH) {
            return $text;
        }

        return substr($text, 0, self::MAX_LENGTH - 3).'...';
    }

    public static function getUpdatesUrl(string $typedToken): ?string
    {
        $token = trim($typedToken);

        if ($token === '') {
            return null;
        }

        return 'https://api.telegram.org/bot'.$token.'/getUpdates';
    }

    public static function testText(string $app): string
    {
        return '[TEST] '.$app;
    }

    private static function relativeLocation(?string $file, ?int $line): ?string
    {
        if (! is_string($file) || $file === '') {
            return null;
        }

        $relative = $file;
        $marker = '/app/';
        $pos = strpos($file, $marker);
        if ($pos !== false) {
            $relative = substr($file, $pos + 1);
        }

        return $relative.($line !== null ? ':'.$line : '');
    }
}
