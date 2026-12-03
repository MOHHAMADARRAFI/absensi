<?php

namespace App\Providers;

use App\Support\SchedulerMonitor;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\Event;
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
        if ($this->app->runningInConsole()) {
            Event::listen(CommandStarting::class, function (CommandStarting $event) {
                if ($event->command === 'schedule:work') {
                    SchedulerMonitor::acquireWorkerLock();
                }
            });

            Event::listen(CommandFinished::class, function (CommandFinished $event) {
                if ($event->command === 'schedule:work') {
                    SchedulerMonitor::releaseWorkerLock();
                } elseif ($event->command === 'schedule:run') {
                    SchedulerMonitor::recordWorkerTick();
                }
            });
        }
    }
}
