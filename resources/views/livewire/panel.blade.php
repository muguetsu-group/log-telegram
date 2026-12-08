<div>
    <x-layout.listing-page>
        <x-slot:header>
            <x-layout.page-header
                :title="__('log-telegram::panel.title')"
                :subtitle="__('log-telegram::panel.subtitle')"
            />
        </x-slot:header>

        <x-slot:alerts>
            @if ($feedback)
                <div class="alert app-alert {{ $feedback['type'] === 'success' ? 'alert-success' : 'alert-danger' }} shadow-sm mb-0" role="alert">
                    {{ $feedback['message'] }}
                </div>
            @endif

            <div class="alert app-alert alert-info shadow-sm mb-0" role="alert">
                <p class="fw-semibold mb-2">{{ __('log-telegram::panel.howto_title') }}</p>
                <ol class="mb-0 ps-3">
                    <li>{{ __('log-telegram::panel.howto_1') }}</li>
                    <li>{{ __('log-telegram::panel.howto_2') }}</li>
                    <li>{{ __('log-telegram::panel.howto_3') }}</li>
                    <li>{{ __('log-telegram::panel.howto_4') }}</li>
                </ol>
            </div>
        </x-slot:alerts>

        <div class="card border shadow-none rounded-3 listing-item">
            <div class="card-body p-4">
                <form wire:submit="save" class="row g-3" novalidate>
                    <div class="col-12">
                        <div class="form-check">
                            <input id="log-telegram-enabled" type="checkbox" class="form-check-input" wire:model="enabled">
                            <label class="form-check-label" for="log-telegram-enabled">
                                {{ __('log-telegram::panel.enabled') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="botToken" class="form-label">{{ __('log-telegram::panel.bot_token') }}</label>
                        <input id="botToken" type="password" wire:model.live="botToken" autocomplete="off"
                               placeholder="{{ $hasBotToken ? __('log-telegram::panel.bot_token_placeholder') : __('log-telegram::panel.bot_token_empty') }}"
                               class="form-control @error('botToken') is-invalid @enderror">
                        @error('botToken') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">{{ $hasBotToken ? __('log-telegram::panel.token_saved') : __('log-telegram::panel.token_missing') }}</div>
                        @if ($this->getUpdatesUrl())
                            <a class="small" href="{{ $this->getUpdatesUrl() }}" target="_blank" rel="noopener noreferrer">
                                {{ __('log-telegram::panel.get_updates') }}
                            </a>
                        @endif
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="chatId" class="form-label">{{ __('log-telegram::panel.chat_id') }}</label>
                        <input id="chatId" type="text" wire:model="chatId" class="form-control @error('chatId') is-invalid @enderror" placeholder="-1001234567890">
                        @error('chatId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="minLevel" class="form-label">{{ __('log-telegram::panel.min_level') }}</label>
                        <select id="minLevel" wire:model="minLevel" class="form-select @error('minLevel') is-invalid @enderror">
                            <option value="warning">{{ __('log-telegram::panel.level_warning') }}</option>
                            <option value="error">{{ __('log-telegram::panel.level_error') }}</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="cooldownMinutes" class="form-label">{{ __('log-telegram::panel.cooldown') }}</label>
                        <input id="cooldownMinutes" type="number" min="1" max="1440" wire:model="cooldownMinutes"
                               class="form-control @error('cooldownMinutes') is-invalid @enderror">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">{{ __('log-telegram::panel.save') }}</button>
                        <button type="button" class="btn btn-outline-secondary" wire:click="sendTest">
                            {{ __('log-telegram::panel.send_test') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </x-layout.listing-page>
</div>
