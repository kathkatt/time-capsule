<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            // Render exposes the public service URL here; use it so generated
            // share links point at the real domain, not http://localhost.
            if ($renderUrl = getenv('RENDER_EXTERNAL_URL')) {
                URL::forceRootUrl($renderUrl);
            }

            URL::forceScheme('https');
        }
    }
}
