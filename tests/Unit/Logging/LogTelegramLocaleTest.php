<?php

namespace Doublefront\LogTelegram\Tests\Unit\Logging;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Translation\FileLoader;
use Illuminate\Translation\Translator;
use PHPUnit\Framework\TestCase;

class LogTelegramLocaleTest extends TestCase
{
    public function test_pt_br_resolves_portuguese_howto_instead_of_english_fallback(): void
    {
        $path = dirname(__DIR__, 3).'/resources/lang';
        $loader = new FileLoader(new Filesystem(), $path);
        $loader->addNamespace('log-telegram', $path);

        $translator = new Translator($loader, 'pt_BR');
        $translator->setFallback('en');

        $this->assertSame(
            'Como ligar este app a um grupo',
            $translator->get('log-telegram::panel.howto_title'),
        );
    }
}
