<?php

namespace Doublefront\LogTelegram\Logging;

final readonly class LogTelegramSnapshot
{
    public function __construct(
        public bool $enabled,
        public string $botToken,
        public string $chatId,
        public string $minLevel,
        public int $cooldownSeconds,
        public string $appLabel,
    ) {}

    public function armed(): bool
    {
        return LogTelegramGate::armed($this->enabled, $this->botToken, $this->chatId);
    }
}
