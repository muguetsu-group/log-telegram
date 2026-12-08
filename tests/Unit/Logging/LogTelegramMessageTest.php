<?php

namespace Doublefront\LogTelegram\Tests\Unit\Logging;

use Doublefront\LogTelegram\Logging\LogTelegramMessage;
use PHPUnit\Framework\TestCase;

class LogTelegramMessageTest extends TestCase
{
    public function test_formats_on_call_ping_without_html_parse_mode(): void
    {
        $text = LogTelegramMessage::format(
            level: 'ERROR',
            app: 'noscreen',
            message: 'SQLSTATE[40P01]: deadlock <detected>',
            exceptionClass: 'Illuminate\\Database\\QueryException',
            file: '/var/www/app/Services/Flow/FlowEngine.php',
            line: 214,
        );

        $this->assertStringContainsString('[ERROR] noscreen', $text);
        $this->assertStringContainsString('SQLSTATE[40P01]: deadlock <detected>', $text);
        $this->assertStringContainsString('Illuminate\\Database\\QueryException', $text);
        $this->assertStringContainsString('app/Services/Flow/FlowEngine.php:214', $text);
        $this->assertLessThanOrEqual(3500, strlen($text));
    }

    public function test_truncates_long_messages(): void
    {
        $text = LogTelegramMessage::format(
            level: 'WARNING',
            app: 'guaira',
            message: str_repeat('x', 8000),
            exceptionClass: null,
            file: null,
            line: null,
        );

        $this->assertLessThanOrEqual(3500, strlen($text));
    }

    public function test_builds_get_updates_url_from_typed_token_only(): void
    {
        $this->assertNull(LogTelegramMessage::getUpdatesUrl(''));
        $this->assertSame(
            'https://api.telegram.org/bot123:abc/getUpdates',
            LogTelegramMessage::getUpdatesUrl('123:abc'),
        );
    }
}
