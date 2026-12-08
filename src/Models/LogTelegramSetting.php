<?php

namespace Doublefront\LogTelegram\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

/**
 * @property bool $enabled
 * @property string|null $bot_token
 * @property string|null $chat_id
 * @property string $min_level
 * @property int $cooldown_seconds
 */
class LogTelegramSetting extends Model
{
    protected $table = 'log_telegram_settings';

    protected $fillable = [
        'enabled',
        'bot_token',
        'chat_id',
        'min_level',
        'cooldown_seconds',
    ];

    protected $hidden = [
        'bot_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'bot_token' => 'encrypted',
            'cooldown_seconds' => 'integer',
        ];
    }

    /**
     * @param  mixed  $value
     * @return mixed
     */
    protected function castAttribute($key, $value)
    {
        try {
            return parent::castAttribute($key, $value);
        } catch (DecryptException $exception) {
            if ($key !== 'bot_token') {
                throw $exception;
            }

            Log::debug('log-telegram: token could not be decrypted (APP_KEY mismatch?). Re-save in the panel.', [
                '_log_telegram' => true,
                'attribute' => $key,
            ]);

            return null;
        }
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'enabled' => false,
            'min_level' => 'warning',
            'cooldown_seconds' => 300,
        ]);
    }
}
