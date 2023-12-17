<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
use App\Models\MemberCourseDetails;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TeacherLateReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'teacher:late_reminder';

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

        $tz = system_tz();
        $today = Carbon::parse(now($tz));
        $newTime = $today->copy()->subMinutes(3);
        $time = $newTime->format('H:i:00');

        $sessions = MemberCourseDetails::select('id', 'student_id', 'teacher_id')->with('teacher','student')
            ->whereDate('admin_date', $today->toDateString())
            ->whereIn('class_status', ['1', '2'])
            ->whereTime('admin_time', $time)
            ->where([['teacher_reminder_at', null], ['t_start_at',null]])
            ->get();

        $send = new Controller();

        foreach ($sessions as $session) {
            $teacherName = $session->teacher->first_name . ' ' . $session->teacher->last_name;
            $teacherPhone = $session->teacher->phone;
            $teacherGroup = $session->teacher->group_id;
            $studentName = $session->student->name;

            $msg = "*CLASS REMINDER*\r\n\r\n*Teacher Name:* " . $teacherName . "\r\n*Student Name:* " . $studentName . "\r\n============\r\nIt is to inform you that you have a class and you did not join yet.\r\n*You are 3 minutes late now.*\r\nKindly use the following link to log in to your account:\r\n" . route('teacher.home') . "\r\nJazakaAllah\r\n" . system_details()->company_name . " Support Team";

            $data = $send->whatsappSender("send-group-message", "POST", "$teacherGroup", "$msg");

            if ($data === '404') {
                $send->whatsappSenderManagement("send-group-message", "POST", "$teacherGroup", "$msg");
            }

            // Update teacher_reminder_at only if the message is successfully sent
            MemberCourseDetails::find($session->id)->update(['teacher_reminder_at' => $today->format('Y-m-d H:i')]);
        }

    }
}
