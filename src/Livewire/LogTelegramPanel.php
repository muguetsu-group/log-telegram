<?php

namespace Doublefront\LogTelegram\Livewire;

use Doublefront\LogTelegram\Jobs\SendTelegramLogJob;
use Doublefront\LogTelegram\Logging\LogTelegramMessage;
use Doublefront\LogTelegram\Models\LogTelegramSetting;
use Doublefront\LogTelegram\Support\LogTelegram;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Telegram — plantão')]
class LogTelegramPanel extends Component
{
    public bool $enabled = false;

    public string $botToken = '';

    public string $chatId = '';

    public string $minLevel = 'warning';

    public int $cooldownMinutes = 5;

    public bool $hasBotToken = false;

    /** @var array{type: string, message: string}|null */
    public ?array $feedback = null;

    public function mount(): void
    {
        $settings = LogTelegramSetting::current();

        $this->enabled = (bool) $settings->enabled;
        $this->chatId = (string) ($settings->chat_id ?? '');
        $this->minLevel = (string) ($settings->min_level ?: 'warning');
        $this->cooldownMinutes = max(1, (int) round(((int) $settings->cooldown_seconds) / 60));
        $this->hasBotToken = filled($settings->bot_token);
        $this->botToken = '';
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'enabled' => ['boolean'],
            'botToken' => [$this->hasBotToken ? 'nullable' : 'required', 'string', 'max:255'],
            'chatId' => ['required', 'string', 'max:64'],
            'minLevel' => ['required', 'in:warning,error'],
            'cooldownMinutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ];
    }

    public function getUpdatesUrl(): ?string
    {
        return LogTelegramMessage::getUpdatesUrl($this->botToken);
    }

    public function save(): void
    {
        $this->validate();

        $settings = LogTelegramSetting::current();
        $settings->enabled = $this->enabled;
        $settings->chat_id = trim($this->chatId);
        $settings->min_level = $this->minLevel;
        $settings->cooldown_seconds = $this->cooldownMinutes * 60;

        if ($this->botToken !== '') {
            $settings->bot_token = trim($this->botToken);
        }

        $settings->save();
        LogTelegram::forgetCache();

        $this->botToken = '';
        $this->hasBotToken = filled($settings->bot_token);
        $this->feedback = [
            'type' => 'success',
            'message' => __('log-telegram::panel.saved'),
        ];
    }

    public function sendTest(): void
    {
        $settings = LogTelegramSetting::current();
        $token = $this->botToken !== '' ? trim($this->botToken) : (string) ($settings->bot_token ?? '');
        $chatId = trim($this->chatId) !== '' ? trim($this->chatId) : (string) ($settings->chat_id ?? '');

        if ($token === '' || $chatId === '') {
            $this->feedback = [
                'type' => 'danger',
                'message' => __('log-telegram::panel.test_missing'),
            ];

            return;
        }

        $ok = SendTelegramLogJob::send(
            $token,
            $chatId,
            LogTelegramMessage::testText(LogTelegram::appLabel()),
        );

        $this->feedback = $ok
            ? ['type' => 'success', 'message' => __('log-telegram::panel.test_ok')]
            : ['type' => 'danger', 'message' => __('log-telegram::panel.test_fail')];
    }

    public function render(): View
    {
        return view('log-telegram::livewire.panel')
            ->layout(config('log-telegram.layout', 'layouts.app'));
    }
}
