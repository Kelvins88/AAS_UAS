<?php

namespace App\Providers;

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
        \Illuminate\Validation\Rules\Password::defaults(fn() => \Illuminate\Validation\Rules\Password::min(8)->letters()->numbers());

        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Failed::class, fn($e) =>
        \Illuminate\Support\Facades\Log::warning('LOGIN_GAGAL', ['email'=>$e->credentials['email'] ?? null, 'ip'=>request()->ip()]));
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, fn($e) =>
        \Illuminate\Support\Facades\Log::info('LOGIN_OK', ['user'=>$e->user->id, 'ip'=>request()->ip()]));
    }
}
