<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use App\Observers\CourseObserver;
use App\Observers\InterestObserver;
use App\Observers\RecommendationObserver;
use App\Observers\RuleObserver;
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
        Course::observe(CourseObserver::class);
        Interest::observe(InterestObserver::class);
        Recommendation::observe(RecommendationObserver::class);
        Rule::observe(RuleObserver::class);
    }
}
