<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run our auto-mark-absent command every minute
        $schedule->command('attendance:auto-mark-absent')
                 ->everyMinute()
                 ->timezone('Asia/Jakarta');

        // Pembersihan otomatis file foto absensi yang berusia lebih dari 7 hari
        // Dijalankan setiap hari pukul 01:00 WIB (dini hari saat traffic server rendah)
        $schedule->command('attendance:clean-old-photos')
                 ->dailyAt('01:00')
                 ->timezone('Asia/Jakarta')
                 ->withoutOverlapping()
                 ->runInBackground();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
