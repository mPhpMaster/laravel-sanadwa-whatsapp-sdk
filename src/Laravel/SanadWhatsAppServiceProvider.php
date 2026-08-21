<?php

declare(strict_types=1);

namespace Sanadwa\WhatsApp\Laravel;

use Illuminate\Support\ServiceProvider;
use Sanadwa\WhatsApp\SanadWhatsApp;

if (! class_exists(ServiceProvider::class)) {
    return;
}

final class SanadWhatsAppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $configPath = __DIR__.'/../../config/sanadwa.php';
        $this->mergeConfigFrom($configPath, 'sanadwa');

        $this->app->singleton(SanadWhatsApp::class, static function ($app): SanadWhatsApp {
            $config = $app->make('config')->get('sanadwa', []);

            return new SanadWhatsApp([
                'apiKey' => $config['api_key'] ?? null,
                'baseUrl' => $config['base_url']
                    ?? 'https://api.sanadwa.com/api/public/v1',
                'retries' => (int) ($config['retries'] ?? 5),
                'timeout' => (float) ($config['timeout'] ?? 30.0),
                'connectTimeout' => (float) ($config['connect_timeout'] ?? 10.0),
            ]);
        });
    }

    public function boot(): void
    {
        $configPath = __DIR__.'/../../config/sanadwa.php';
        $this->publishes([
            $configPath => $this->app->configPath('sanadwa.php'),
        ], 'sanadwa-config');
    }
}
