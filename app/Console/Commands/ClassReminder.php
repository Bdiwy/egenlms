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
        // Get the system timezone
        $systemTz = system_tz();
        // Get the current time in the system timezone without seconds
        $currentDateTime = Carbon::parse(now($systemTz))->setSeconds(0);
        // Initialize the controller to send reminders
        $send = new Controller;
        // Query sessions that are active
        $sessions = MemberCourseDetails::select('id', 'status', 'class_status', 'admin_date', 'admin_time', 'parent_id')
            ->whereIn('class_status', ['1', '2'])
            ->whereIn('status', ['1', '2', '10'])
            ->get();
        // Loop through each session
        $ar = [];
        foreach ($sessions as $session) {
            // Get the student's timezone (assuming you have a method to fetch it)
            $studentTz = parent_tz($session->parent_id);
//            ($session->admin_time);
            // Get the current time in the student's timezone without seconds
            $studentCurrentDateTime = Carbon::parse(now($studentTz))->setSeconds(0);
            // Calculate the session time in the student's timezone
            $trimmedAdminTime = explode(':', $session->admin_time);
            $trimmedAdminTime = $trimmedAdminTime[0] . ":" . $trimmedAdminTime[1];
            $sessionDateTime = Carbon::createFromFormat('Y-m-d H:i', $session->admin_date . ' ' . $trimmedAdminTime, $systemTz)
                ->setTimezone($studentTz)
                ->setSeconds(0);
            // Calculate the reminder time (2 hours before the session)
            $reminderTime = $sessionDateTime->copy()->subHours(2);
            // Check if the current student time is within the reminder window
            if ($studentCurrentDateTime->equalTo($reminderTime)) {
                // Send the reminder
                $send->sendClassReminderByAllMethods($session->id);
            }
        }
    }
}
