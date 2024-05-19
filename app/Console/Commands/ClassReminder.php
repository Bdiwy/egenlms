<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\MemberCourse;
use Illuminate\Console\Command;
use App\Models\MemberCourseDetails;
use Illuminate\Contracts\Queue\ShouldQueue;

class ClassReminder extends Command implements ShouldQueue
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'class:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Class reminder every 2 hours to send reminder ';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $tz = system_tz();
        $today = Carbon::parse(now($tz))->format('Y-m-d');
        // Calculate the start of the next day
        $nextDayStart = Carbon::parse(now($tz))->addDay()->startOfDay();
        // return Carbon::parse(now($tz))->addHours(2)->format('H:i');
        $sessions = MemberCourseDetails::select('id', 'status', 'class_status', 'admin_date')
            ->whereIn('class_status', ['1', '2'])
            ->whereIn('status', ['1', '2', '10'])
            ->where(function ($query) use ($today, $nextDayStart, $tz) {
                $query->whereDate('admin_date', $today)
                    ->whereTime('admin_time', Carbon::parse(now($tz))->addHours(2)->format('H:i'));

                $currentAdminDateTime = Carbon::now($tz)->setSeconds(0);
                if ($currentAdminDateTime->hour >= 22 && $currentAdminDateTime->hour < 0) {
                    $query->orWhere(function ($query) use (
                        $nextDayStart,
                        $currentAdminDateTime
                    ) {
                        $query->whereDate('admin_date', $nextDayStart->format('Y-m-d'))
                            ->whereTime('admin_time', $currentAdminDateTime->addHours(2)->format('H:i'));
                    });
                }
            })
            ->get();
        $send = new Controller;
        foreach ($sessions as $session) {
            $send->sendClassReminderByAllMethods($session->id);
        }
    }
}
