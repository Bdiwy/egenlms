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




        // $course = MemberCourse::with('teacher','parent','family_member')->find(3);
        // $schedual = $course->schedule;
        // $course->teacher()
        // dd( $schedual);
        $tz = system_tz();
        // dd($tz);
        $today = Carbon::parse(now($tz))->format('Y-m-d');
///////  why he add 2 hour dont minus 2 hours from student_time
        $nowafter = Carbon::parse(now($tz))->addHours(2)->format('H:i') . ":00";
        $sessions = MemberCourseDetails::select('id','status','class_status','admin_date')
        ->whereIn('class_status', ['1', '2'])
        ->whereIn('status', ['1', '2', '10'])
        ->whereDate('admin_date', '=', $today)
        ->whereTime('admin_time','=',  $nowafter) /////
        ->get();

        // dd($sessions);
        $send = new Controller;
        foreach ($sessions as $session) {
            // dd($session->id);
            $send->sendClassReminderByAllMethods($session->id, 1);
        }
    }
}
