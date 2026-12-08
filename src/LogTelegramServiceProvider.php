<?php

namespace Doublefront\LogTelegram;

use Doublefront\LogTelegram\Livewire\LogTelegramPanel;
use Doublefront\LogTelegram\Support\LogTelegram;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class LogTelegramServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/log-telegram.php', 'log-telegram');

        $this->app->booting(function () {
            LogTelegram::tapStack();
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'log-telegram');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'log-telegram');
        Livewire::component('log-telegram.panel', LogTelegramPanel::class);
        $this->loadRoutesFrom(__DIR__.'/../routes/log-telegram.php');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/log-telegram.php' => config_path('log-telegram.php'),
            ], 'log-telegram-config');
        }
    }
}
