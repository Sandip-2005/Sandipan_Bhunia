<?php

namespace App\Providers;

use App\Services\ThemeService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ThemeService::class, function () {
            return new ThemeService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_contains((string) config('app.url'), 'https://') || app()->environment('production')) {
            URL::forceScheme('https');
        }

        // Share compiled theme tokens and active theme with public views
        View::composer(['layout', 'home', 'pages.*', 'components.*'], function ($view) {
            /** @var ThemeService $themeService */
            $themeService = app(ThemeService::class);

            $view->with([
                'activeTheme' => $themeService->getActiveTheme(),
                'themeCss' => $themeService->getCompiledCss(),
                'themeService' => $themeService,
            ]);
        });
    }
}
