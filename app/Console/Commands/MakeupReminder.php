<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use App\Mail\ClassReminderNew;
use App\Models\UserSetting;
use App\Models\Teacher;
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
         $today = Carbon::parse(now(system_tz()))->format('Y-m-d');

          $data = MemberCourseDetails::select('id', 'teacher_id', 'student_id', 'parent_id', 'admin_time', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')
            ->with('teacher', 'student', 'course_material')
            ->whereIn('class_status', ['1', '2'])
            ->where([['admin_date', $today], ['reschedual_from', '!=', null]])
            ->orderBy('admin_time', 'ASC')->get();

        $send = new Controller;

        foreach ($data as $session) {
           $send->sendClassReminderByAllMethods($session->id, 11, 0);
        }
    }
}
