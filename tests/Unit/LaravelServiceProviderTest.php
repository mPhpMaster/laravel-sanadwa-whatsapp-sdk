<?php

declare(strict_types=1);

namespace Sanadwa\WhatsApp\Tests\Unit;

use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Contracts\Foundation\Application;
use Sanadwa\WhatsApp\Laravel\SanadWhatsAppServiceProvider;
use Sanadwa\WhatsApp\SanadWhatsApp;
use Sanadwa\WhatsApp\Tests\TestCase;

final class LaravelServiceProviderTest extends TestCase
{
    public function test_it_registers_a_configured_sdk_singleton(): void
    {
        $container = new Container;
        $container->instance('config', new Repository([
            'sanadwa' => [
                'api_key' => 'test-api-key',
                'base_url' => 'https://example.test/api',
                'retries' => 2,
                'timeout' => 5.0,
                'connect_timeout' => 1.0,
            ],
        ]));

        /** @var Application $application */
        $application = $container;
        (new SanadWhatsAppServiceProvider($application))->register();

        $first = $container->make(SanadWhatsApp::class);
        $second = $container->make(SanadWhatsApp::class);

        self::assertInstanceOf(SanadWhatsApp::class, $first);
        self::assertSame($first, $second);
    }
}
