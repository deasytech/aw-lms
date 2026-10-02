<?php

namespace App\Providers;

use App\Models\IntegrationSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->applyIntegrationSettings();
    }

    /**
     * Override config values with credentials saved from the admin Integrations page.
     */
    protected function applyIntegrationSettings(): void
    {
        try {
            if (!Schema::hasTable('integration_settings')) {
                return;
            }

            foreach (IntegrationSetting::query()->get() as $setting) {
                if (filled($setting->value)) {
                    config([$setting->key => $setting->value]);
                }
            }
        } catch (\Throwable $e) {
            // Database unavailable (e.g. during build/migrate); fall back to .env values.
        }
    }
}
