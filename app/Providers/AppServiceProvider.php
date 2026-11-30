<?php

namespace App\Providers;

use App\Contracts\WahaGatewayInterface;
use App\Gateways\Waha\WahaHttpGateway;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WahaGatewayInterface::class, WahaHttpGateway::class);
    }

    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimiters();
    }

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

    protected function configureRateLimiters(): void
    {
        RateLimiter::for('api-ip', function (Request $request): Limit {
            return Limit::perMinute(120)->by('ip:'.(string) $request->ip());
        });

        RateLimiter::for('client-api', function (Request $request): Limit {
            $apiKey = $request->attributes->get('api_key');

            if ($apiKey !== null) {
                return Limit::perMinute(60)->by('api_key:'.$apiKey->id);
            }

            $apiUser = $request->attributes->get('api_user');

            if ($apiUser !== null) {
                return Limit::perMinute(60)->by('user:'.$apiUser->id);
            }

            return Limit::perMinute(60)->by('ip:'.(string) $request->ip());
        });

        RateLimiter::for('waha-webhook', function (Request $request): Limit {
            return Limit::perMinute(300)->by((string) $request->ip());
        });
    }
}
