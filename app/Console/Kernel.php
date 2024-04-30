<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('class:reminder')->everyFiveMinutes()->appendOutputTo(storage_path('logs/class_reminder.log'));
        $schedule->command('teacher:daily_reminder')->dailyAt('0:00')->appendOutputTo(storage_path('logs/teacher_daily_reminder.log'));
        $schedule->command('teacher:late_reminder')->cron('3,18,23,33,43,48 * * * *')->appendOutputTo(storage_path('logs/teacher_late_reminder.log'));
        // $schedule->command('invoice:daily_sender')->d('1:00')->appendOutputTo(storage_path('logs/invoice_daily_sender.log'));
        $schedule->command('invoice:daily_sender')->dailyAt('1:00')->appendOutputTo(storage_path('logs/invoice_daily_sender.log'));
        $schedule->command('invoice:reminder')->dailyAt('2:00')->appendOutputTo(storage_path('logs/invoice_reminder.log'));
        $schedule->command('reminder:make_up')->dailyAt('3:00')->appendOutputTo(storage_path('logs/reminder_make_up.log'));
        $schedule->command('auto:makeup')->dailyAt('4:00')->appendOutputTo(storage_path('logs/auto_make_up.log'));
        $schedule->command('database:backup')->dailyAt('5:00')->appendOutputTo(storage_path('logs/db_backup.log'));
        $schedule->command('conflicts:store')->hourly()->appendOutputTo(storage_path('logs/conflicts.log'));
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}

