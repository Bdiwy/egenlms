<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use App\Mail\ClassReminderNew;
use App\Models\UserSetting;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SystemNotify;
use Illuminate\Support\Facades\Mail;
use FilesystemIterator;
class MakeupReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:make_up';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $all_timezones = Student::where('status', 'Active')
            ->select('timezone')
            ->distinct()
            ->get();
        $student_ids = [];
        foreach ($all_timezones as $timezone) {
            $current_time = Carbon::now($timezone->timezone);
            if ($current_time->format('H:i') === '00:00') {
                $student_ids = array_merge(
                    $student_ids,
                    Student::where('timezone', $timezone->timezone)->where('status', 'Active')->pluck('id')->toArray()
                );
            }
        }
        $data = MemberCourseDetails::select('id', 'teacher_id', 'student_id', 'parent_id', 'admin_time', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')
            ->with('teacher', 'student', 'course_material')
            ->whereIn('class_status', ['1', '2'])
            ->whereIn('parent_id', $student_ids)
            ->where([['student_date', $current_time->format('Y-m-d')], ['reschedual_from', '!=', null]])
            ->where('status', '1')
            ->orderBy('admin_time', 'ASC')
            ->get();
        $send = new Controller;

        foreach ($data as $session) {
           $send->sendClassReminderByAllMethods($session->id, 11, 0);
        }
    }
}
