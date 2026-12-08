<?php

$candidates = [
    __DIR__.'/../vendor/autoload.php',
];

foreach ($candidates as $autoload) {
    if (is_file($autoload)) {
        require $autoload;

        return;
    }
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'Doublefront\\LogTelegram\\';
    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $src = dirname(__DIR__).'/src/'.$relative.'.php';

    if (is_file($src)) {
        require $src;
    }
});
