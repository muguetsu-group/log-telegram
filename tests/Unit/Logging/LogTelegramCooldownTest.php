<?php

namespace Doublefront\LogTelegram\Tests\Unit\Logging;

use Doublefront\LogTelegram\Logging\LogTelegramCooldown;
use PHPUnit\Framework\TestCase;

class LogTelegramCooldownTest extends TestCase
{
    public function test_same_level_and_message_share_a_key(): void
    {
        $a = LogTelegramCooldown::key('ERROR', 'deadlock detected');
        $b = LogTelegramCooldown::key('ERROR', 'deadlock detected');
        $c = LogTelegramCooldown::key('WARNING', 'deadlock detected');

        $this->assertSame($a, $b);
        $this->assertNotSame($a, $c);
        $this->assertStringStartsWith('log-telegram:', $a);
    }
}
