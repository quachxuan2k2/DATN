<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PaginationService;
use App\Services\BreadcrumbService;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\HtmlString;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PaginationService::class, function () {
            dd(new PaginationService());
            return new PaginationService();
        });
        $this->app->singleton(BreadcrumbService::class, function () {
            return new BreadcrumbService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            'panels::topbar.start',
            fn () => new HtmlString('<a class="font-bold hover:underline" href="/">Trang chủ</a>')
        );

        // URL::forceScheme('https');

        Request::macro('hasValidSignature', function ($absolute = true) {
            return true;
        });
    }
}
