<?php

namespace App\Providers;

use App\Models\PracticeArea;
use App\Models\SiteSetting;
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
        require_once app_path('Support/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceScheme('https');

        // Fire workflow automation rules on key domain events.
        \App\Models\Matter::created(fn ($m) => \App\Services\WorkflowEngine::fire('matter.created', $m));
        \App\Models\Lead::created(fn ($l) => \App\Services\WorkflowEngine::fire('lead.created', $l));
        \App\Models\ConsultationBooking::created(fn ($c) => \App\Services\WorkflowEngine::fire('consultation.booked', $c));

        // Share site settings + nav data with every view (header/footer partials).
        View::composer('*', function ($view) {
            static $settings = null, $nav = null;

            if ($settings === null) {
                try {
                    $settings = Schema::hasTable('site_settings') ? SiteSetting::cached() : [];
                    $nav = Schema::hasTable('practice_areas')
                        ? PracticeArea::where('is_active', true)->orderBy('sort_order')->get(['title', 'slug'])
                        : collect();
                } catch (\Throwable $e) {
                    $settings = [];
                    $nav = collect();
                }
            }

            $view->with('settings', $settings)
                 ->with('navPracticeAreas', $nav);
        });
    }
}
