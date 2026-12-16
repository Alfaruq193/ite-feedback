<?php

namespace App\Providers;

use App\Models\ItFeedback;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(10)->by(
                Str::transliterate(Str::lower($request->string('email')->toString())).'|'.$request->ip()
            );
        });

        RateLimiter::for('password-update', function (Request $request): Limit {
            return Limit::perMinute(6)->by(
                ($request->user()?->getAuthIdentifier() ?? 'guest').'|'.$request->ip()
            );
        });

        View::composer('layouts.admin', function (BladeView $view): void {
            $totalFeedbacks = ItFeedback::query()->count();
            $pendingVerifications = ItFeedback::query()
                ->whereNull('verified_category_id')
                ->whereHas('problemCategory', function (Builder $query): void {
                    $query->where('is_other', true);
                })
                ->count();

            $view->with([
                'navTotalFeedbacks' => $totalFeedbacks,
                'navPendingVerifications' => $pendingVerifications,
            ]);
        });
    }
}
