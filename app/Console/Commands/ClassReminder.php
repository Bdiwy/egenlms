<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Student;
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

        $nowafter = Carbon::parse(now($tz))->addHours(2)->format('H:i') . ":00";


        return $sessions = MemberCourseDetails::select('id', 'parent_id', 'teacher_id', 'student_id', 'student_time')
        ->whereIn('class_status', ['1', '2'])
        ->whereIn('status', ['1', '2', '10'])
        ->whereDate('admin_date', "=", $today)
        ->whereTime('admin_time', '=', $nowafter)
        ->get();

        // $sessions = MemberCourseDetails::select('parent_id', 'teacher_id', 'student_id', 'student_time')->where('type','1')->get();

        foreach ($sessions as $session) {

            $send = new Controller;
            $send->sendClassReminderByAllMethods();
            
            $studentName = student_name($session->student_id);
            $parentData = Student::select('group_id', 'phone')->where('id', $session->parent_id)->first();

            $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has session after *2 Hours* at: *" . date('h:i A', strtotime($session->student_time)) . "* with teacher: *" . teacher_name($session->teacher_id) . "*\n\n*Please be on time*\n\n*" . system_details()->company_name . " Support team*";
        }
    }
}
