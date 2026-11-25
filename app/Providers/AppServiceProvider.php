<?php

namespace App\Providers;

use App\Models\Sponsor;
use App\Models\TrainingProgram;
use App\Services\EmailOutbox;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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
    }
}
