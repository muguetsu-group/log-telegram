<?php

namespace Doublefront\LogTelegram\Logging;

final class LogTelegramCooldown
{
    public static function key(string $level, string $message): string
    {
        return 'log-telegram:'.sha1(strtoupper($level).'|'.$message);
    }
}
