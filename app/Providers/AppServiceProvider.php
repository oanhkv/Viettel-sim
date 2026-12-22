<?php

namespace App\Providers;

use App\Models\SupportMessage;
use App\Services\NotificationCenterService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Model::preventLazyLoading(! app()->isProduction());

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(
                Str::lower($request->string('email')->toString()).'|'.$request->ip(),
            );
        });

        RateLimiter::for('password-reset', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(90)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('chat', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        View::composer('layouts.app', function ($view): void {
            $user = auth()->user();
            $view->with('customerNotificationCenter', $user
                ? app(NotificationCenterService::class)->dropdown($user, NotificationCenterService::CUSTOMER)
                : ['unread' => collect(), 'read' => collect(), 'unread_count' => 0]);
        });

        View::composer('layouts.admin', function ($view): void {
            $user = auth()->user();
            $view->with([
                'adminNotificationCenter' => $user
                    ? app(NotificationCenterService::class)->dropdown($user, NotificationCenterService::ADMIN)
                    : ['unread' => collect(), 'read' => collect(), 'unread_count' => 0],
                'supportUnread' => $user?->hasPermission('support.view')
                    ? SupportMessage::where('sender_type', 'customer')->whereNull('read_at')->count()
                    : 0,
            ]);
        });
    }
}
