<?php

namespace Doublefront\LogTelegram\Logging;

use Doublefront\LogTelegram\Jobs\SendTelegramLogJob;
use Doublefront\LogTelegram\Support\LogTelegram;
use Illuminate\Support\Facades\Cache;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord;
use Throwable;

class LogTelegramHandler extends AbstractProcessingHandler
{
    /**
     * @param  (callable(): ?LogTelegramSnapshot)|null  $snapshot
     * @param  (callable(string, int): bool)|null  $acquireCooldown
     * @param  (callable(array{botToken: string, chatId: string, text: string}): void)|null  $dispatch
     */
    public function __construct(
        private $snapshot = null,
        private $acquireCooldown = null,
        private $dispatch = null,
        int|string|Level $level = Level::Debug,
        bool $bubble = true,
    ) {
        parent::__construct($level, $bubble);
    }

    protected function write(LogRecord $record): void
    {
        if (LogTelegramGate::skipInternal($record->context)) {
            return;
        }

        $snapshot = $this->resolveSnapshot();

        if ($snapshot === null || ! $snapshot->armed()) {
            return;
        }

        if (! LogTelegramGate::meetsLevel($snapshot->minLevel, $record->level->getName())) {
            return;
        }

        $key = LogTelegramCooldown::key($record->level->getName(), $record->message);

        if (! $this->tryCooldown($key, $snapshot->cooldownSeconds)) {
            return;
        }

        $exception = $record->context['exception'] ?? null;
        $exceptionClass = $exception instanceof Throwable ? $exception::class : null;
        $file = $exception instanceof Throwable ? $exception->getFile() : null;
        $line = $exception instanceof Throwable ? $exception->getLine() : null;

        $payload = [
            'botToken' => $snapshot->botToken,
            'chatId' => $snapshot->chatId,
            'text' => LogTelegramMessage::format(
                $record->level->getName(),
                $snapshot->appLabel,
                $record->message,
                $exceptionClass,
                $file,
                $line,
            ),
        ];

        $this->send($payload);
    }

    private function resolveSnapshot(): ?LogTelegramSnapshot
    {
        if ($this->snapshot !== null) {
            return ($this->snapshot)();
        }

        return LogTelegram::snapshot();
    }

    private function tryCooldown(string $key, int $seconds): bool
    {
        if ($this->acquireCooldown !== null) {
            return ($this->acquireCooldown)($key, $seconds);
        }

        return Cache::add($key, 1, $seconds);
    }

    /**
     * @param  array{botToken: string, chatId: string, text: string}  $payload
     */
    private function send(array $payload): void
    {
        if ($this->dispatch !== null) {
            ($this->dispatch)($payload);

            return;
        }

        SendTelegramLogJob::dispatch($payload['botToken'], $payload['chatId'], $payload['text']);
    }
}
