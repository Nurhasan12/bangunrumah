<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();

        // 1. Tangani ngrok & proxy secara dinamis untuk URL generator & redirect
        if (request()->hasHeader('x-forwarded-host')) {
            $scheme = request()->header('x-forwarded-proto', 'https');
            $host = request()->header('x-forwarded-host');
            URL::forceRootUrl("{$scheme}://{$host}");
            URL::forceScheme($scheme);
        } elseif (config('app.url') && !str_contains(config('app.url'), 'localhost') && !str_contains(config('app.url'), '127.0.0.1')) {
            if (str_starts_with(config('app.url'), 'https')) {
                URL::forceScheme('https');
            }
            URL::forceRootUrl(config('app.url'));
        }

        // 2. Bersihkan url.intended jika tersimpan URL localhost dari sesi sebelumnya
        if (session()->has('url.intended')) {
            $intended = session('url.intended');
            if (str_contains($intended, 'localhost') || str_contains($intended, '127.0.0.1')) {
                session()->forget('url.intended');
            }
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
