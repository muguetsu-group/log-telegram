<?php

namespace Doublefront\LogTelegram\Tests\Unit\Logging;

use Doublefront\LogTelegram\Logging\LogTelegramGate;
use PHPUnit\Framework\TestCase;

class LogTelegramGateTest extends TestCase
{
    public function test_disarmed_when_disabled_or_missing_credentials(): void
    {
        $this->assertFalse(LogTelegramGate::armed(false, 'token', '-1001'));
        $this->assertFalse(LogTelegramGate::armed(true, '', '-1001'));
        $this->assertFalse(LogTelegramGate::armed(true, 'token', ''));
        $this->assertTrue(LogTelegramGate::armed(true, 'token', '-1001'));
    }

    public function test_warning_min_level_accepts_error_and_rejects_info(): void
    {
        $this->assertTrue(LogTelegramGate::meetsLevel('warning', 'WARNING'));
        $this->assertTrue(LogTelegramGate::meetsLevel('warning', 'ERROR'));
        $this->assertTrue(LogTelegramGate::meetsLevel('warning', 'CRITICAL'));
        $this->assertFalse(LogTelegramGate::meetsLevel('warning', 'INFO'));
        $this->assertFalse(LogTelegramGate::meetsLevel('error', 'WARNING'));
        $this->assertTrue(LogTelegramGate::meetsLevel('error', 'ERROR'));
    }

    public function test_skips_internal_telegram_context(): void
    {
        $this->assertTrue(LogTelegramGate::skipInternal(['_log_telegram' => true]));
        $this->assertFalse(LogTelegramGate::skipInternal([]));
    }
}
