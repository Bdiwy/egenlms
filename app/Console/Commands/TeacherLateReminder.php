<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Mail;
use App\Models\UserSetting;
use App\Http\Controllers\Controller;
use App\Models\MemberCourseDetails;
use App\Models\Teacher;
use App\Mail\LaterMail;
use App\Models\SystemNotify;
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
        $invoicey = SystemNotify::select('classreminderteacher')->first();
            $sessions = MemberCourseDetails::select('id', 'student_id', 'teacher_id')->with('teacher', 'student')
            ->whereDate('admin_date', $today->toDateString())
            ->whereIn('class_status', ['1', '2'])
            ->whereIn('status', ['1', '2'])
            ->whereTime('admin_time', $time)
            ->where([['teacher_reminder_at', null], ['t_start_at', null]])
            ->get();
        if ($sessions->count() > 0) {
            $send = new Controller();
            if ($invoicey->classreminderteacher != '0') {
            foreach ($sessions as $session) {
                $teacherName = $session->teacher->first_name . ' ' . $session->teacher->last_name;
                $teacherGroup = $session->teacher->group_id;
                $teacherPhone = $session->teacher->phone;
                $studentName = $session->student->name;

                $msg = "*CLASS REMINDER*\r\n\r\n*Teacher Name:* " . $teacherName . "\r\n*Student Name:* " . $studentName . "\r\n============\r\nIt is to inform you that you have a class and you did not join yet.\r\n*You are 3 minutes late now.*\r\nKindly use the following link to log in to your account:\r\n" . route('teacher.home') . "\r\nJazakaAllah\r\n" . system_details()->company_name . " Support Team";
                $msgemail = "Student Name:<b>" . $studentName . "</b><br>It is to inform you that you have a class and you did not join yet.</br>You are 3 minutes late now.</b>Kindly use the following link to log in to your account:<br><br>" . route('teacher.home');

                $msgs = [
                    "teacher" => $teacherName,
//                    "time"=>date("g:i A", strtotime($session->teacher_time)),
                    'msge'=> $msgemail,
                ];
                if ($invoicey->classreminderteacher == '1') {
                    // as user profile
                    $settingsOFUser = UserSetting::where([['user_type','App\Models\Teacher'], [
                        'user_id',$session->teacher->id]])->get();
                    foreach ($settingsOFUser as $userSetting) {
                        if ($userSetting->key == 'class_reminders_by_whatsapp' && $userSetting->value == '1') {
                            // user want invoice to whatsapp
                            $send->whatsappSender([$teacherGroup,$teacherPhone], "$msg", 'high');
                        }
                        if ($userSetting->key == 'class_reminders_by_email' && $userSetting->value == '1') {
                            // user want invoice to email
                            Mail::to($session->teacher->email)->queue(new LaterMail($msgs));
                        }
                    }
                }
                elseif ($invoicey->classreminderteacher == '2') {
                    // system chat
                }
                elseif ($invoicey->classreminderteacher == '3') {
                    // whatsapp
                    $send->whatsappSender([$teacherGroup,$teacherPhone], "$msg", 'high');
                }
                elseif ($invoicey->classreminderteacher == '4') {
                    Mail::to($session->teacher->email)->queue(new LaterMail($msgs));
                }
//                $data = $send->whatsappSender([$teacherGroup,$teacherPhone], "$msg", 'high');
//
//                // Update teacher_reminder_at only if the message is successfully sent
//                MemberCourseDetails::find($session->id)->update(['teacher_reminder_at' => $today->format('Y-m-d H:i')]);
            }
        }
        }
    }
}
