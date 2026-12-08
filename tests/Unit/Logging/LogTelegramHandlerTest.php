<?php

namespace Doublefront\LogTelegram\Tests\Unit\Logging;

use Doublefront\LogTelegram\Logging\LogTelegramHandler;
use Doublefront\LogTelegram\Logging\LogTelegramSnapshot;
use Monolog\Level;
use Monolog\LogRecord;
use PHPUnit\Framework\TestCase;

class LogTelegramHandlerTest extends TestCase
{
    public function test_dispatches_once_for_duplicate_records_in_the_cooldown_window(): void
    {
        $held = [];
        $dispatched = [];
        $handler = $this->handler($held, $dispatched, armed: true);

        $handler->handle($this->record('ERROR', 'deadlock'));
        $handler->handle($this->record('ERROR', 'deadlock'));

        $this->assertCount(1, $dispatched);
        $this->assertSame('-1001', $dispatched[0]['chatId']);
        $this->assertStringContainsString('[ERROR]', $dispatched[0]['text']);
    }

    public function test_does_not_dispatch_when_disarmed(): void
    {
        $held = [];
        $dispatched = [];
        $handler = $this->handler($held, $dispatched, armed: false);

        $handler->handle($this->record('ERROR', 'boom'));

        $this->assertSame([], $dispatched);
    }

    public function test_does_not_dispatch_internal_context(): void
    {
        $held = [];
        $dispatched = [];
        $handler = $this->handler($held, $dispatched, armed: true);

        $handler->handle($this->record('ERROR', 'bot down', ['_log_telegram' => true]));

        $this->assertSame([], $dispatched);
    }

    public function test_does_not_dispatch_info_when_min_level_is_warning(): void
    {
        $held = [];
        $dispatched = [];
        $handler = $this->handler($held, $dispatched, armed: true);

        $handler->handle($this->record('INFO', 'hello'));

        $this->assertSame([], $dispatched);
    }

    /**
     * @param  array<string, true>  $held
     * @param  list<array<string, string>>  $dispatched
     */
    private function handler(array &$held, array &$dispatched, bool $armed): LogTelegramHandler
    {
        $snapshot = $armed
            ? new LogTelegramSnapshot(true, 'token', '-1001', 'warning', 300, 'noscreen')
            : new LogTelegramSnapshot(false, '', '', 'warning', 300, 'noscreen');

        return new LogTelegramHandler(
            snapshot: static fn () => $snapshot,
            acquireCooldown: static function (string $key, int $seconds) use (&$held): bool {
                if (isset($held[$key])) {
                    return false;
                }
                $held[$key] = true;

                return true;
            },
            dispatch: static function (array $payload) use (&$dispatched): void {
                $dispatched[] = $payload;
            },
        );
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function record(string $level, string $message, array $context = []): LogRecord
    {
        return new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'stack',
            level: Level::fromName($level),
            message: $message,
            context: $context,
        );
    }
}
