<?php

namespace App\Providers;

use App\Models\ApiRateLimitHit;
use App\Models\AuditLog;
use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Observers\AuditObserver;
use App\Observers\BookObserver;
use App\Policies\BookPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ReviewPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Book::class, BookPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);

        foreach ([Book::class, Category::class, Order::class, Review::class, User::class] as $auditedModel) {
            $auditedModel::observe(AuditObserver::class);
        }

        Book::observe(BookObserver::class);

        RateLimiter::for('auth', function (Request $request) {
            return [
                Limit::perMinute(10)->by($request->ip()),
                Limit::perSecond(2)->by($request->ip()),
            ];
        });

        RateLimiter::for('public-api', function (Request $request) {
            $tier = $this->resolveApiTier($request->user());
            $limits = [
                'public' => 30,
                'standard' => 60,
                'premium' => 300,
                'admin' => 1000,
            ];
            $perSecond = [
                'public' => 3,
                'standard' => 6,
                'premium' => 20,
                'admin' => 30,
            ];

            $key = $request->user()?->id ?: $request->ip();

            $response = function (Request $request, array $headers) use ($tier, $limits, $key) {
                if (Schema::hasTable('api_rate_limits')) {
                    ApiRateLimitHit::create([
                        'user_id' => $request->user()?->id,
                        'tier' => $tier,
                        'ip_address' => $request->ip(),
                        'route' => $request->path(),
                        'method' => $request->method(),
                        'limit_key' => (string) $key,
                        'meta' => [
                            'headers' => $headers,
                        ],
                    ]);
                }

                return response()->json([
                    'message' => 'Too many requests.',
                    'tier' => $tier,
                    'limit' => $limits[$tier],
                ], 429, $headers);
            };

            return [
                Limit::perMinute($limits[$tier])->by($key)->response($response),
                Limit::perSecond($perSecond[$tier])->by($key.':burst')->response($response),
            ];
        });
    }

    protected function resolveApiTier(?User $user): string
    {
        if (! $user) {
            return 'public';
        }

        if ($user->isAdmin()) {
            return 'admin';
        }

        return match ($user->subscription_tier ?? 'standard') {
            'premium' => 'premium',
            default => 'standard',
        };
    }
}
