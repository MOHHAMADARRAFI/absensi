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

        // Pembersihan otomatis foto absensi mingguan (> 7 hari) setiap hari Jumat pukul 12:00 WIB
        $schedule->command('attendance:cleanup-photos')
                 ->weeklyOn(5, '12:00')
                 ->timezone('Asia/Jakarta')
                 ->withoutOverlapping();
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
