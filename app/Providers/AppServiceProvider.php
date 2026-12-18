<?php

namespace App\Providers;

use App\Models\Sponsor;
use App\Models\TrainingProgram;
use App\Services\EmailOutbox;
use App\Support\Breadcrumbs;
use App\Support\SidebarBadges;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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
        $this->app->singleton(EmailOutbox::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        RateLimiter::for('support-chat', function (Request $request) {
            if ($request->user() !== null) {
                return Limit::perMinute(20)->by('user:'.$request->user()->id);
            }

            return Limit::perMinute(8)->by('ip:'.$request->ip());
        });

        TrainingProgram::saved(function (): void {
            Cache::forget('techtalk.footer-programs');
        });

        View::composer('components.layouts.public', function ($view): void {
            $view->with('footerPrograms', Cache::memo()->remember(
                'techtalk.footer-programs',
                now()->addMinutes(10),
                fn (): array => TrainingProgram::query()
                    ->active()
                    ->orderByDesc('is_featured')
                    ->limit(4)
                    ->pluck('title')
                    ->all(),
            ));

            $view->with(
                'footerSponsors',
                Schema::hasTable('sponsors')
                    ? Sponsor::query()->ordered()->get()
                    : collect(),
            );
        });

        View::composer(['components.layouts.admin', 'components.layouts.portal'], function ($view): void {
            $user = auth()->user();

            if ($user === null) {
                $view->with([
                    'unreadCount' => 0,
                ]);
            } else {
                $user->loadMissing('avatar.uploadedFile');

                $view->with('unreadCount', SidebarBadges::unreadCount($user->id));
            }

            $data = $view->getData();
            $existingBreadcrumbs = $data['breadcrumbs'] ?? null;

            if (! is_array($existingBreadcrumbs)) {
                $pageTitle = $data['pageTitle'] ?? null;

                $view->with(
                    'breadcrumbs',
                    Breadcrumbs::forRequest(is_string($pageTitle) ? $pageTitle : null),
                );
            }
        });
    }
}
