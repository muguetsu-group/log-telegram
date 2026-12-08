<?php

use Doublefront\LogTelegram\Livewire\LogTelegramPanel;
use Illuminate\Support\Facades\Route;

$middleware = array_values(array_filter(array_merge(
    config('log-telegram.route_middleware', ['web', 'auth']),
    [config('log-telegram.permission_middleware')],
)));

Route::middleware($middleware)->get('/log-telegram', LogTelegramPanel::class)->name('log-telegram');
