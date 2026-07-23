<?php

namespace App\Providers;

use App\Models\Event;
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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('layouts.partials.calendar-dropdown', function ($view) {

            $calendarEvents = Event::select(
                'id',
                'title',
                'event_date',
                'event_time',
                'poster',
                'venue'
            )
                ->orderBy('event_date')
                ->get();

            $view->with('calendarEvents', $calendarEvents);

        });
    }
}
