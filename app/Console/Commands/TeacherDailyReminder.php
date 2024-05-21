<?php

namespace App\Console\Commands;

use App\Mail\ClassReminderNew;
use App\Http\Controllers\Controller;
use App\Models\MemberCourseDetails;
use App\Models\UserSetting;
use App\Models\Teacher;
use App\Models\SystemNotify;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use FilesystemIterator;
use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use UnexpectedValueException;

class TeacherDailyReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'teacher:daily_reminder';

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
        $teachers = Teacher::select('id', 'first_name', 'last_name', 'timezone', 'group_id', 'phone', 'email')
            ->where('status', 'Active')
            ->get();

        $send = new Controller;
        $invoicey = SystemNotify::select('classreminderteacher', 'appnotifiy')->first();

        if ($invoicey->classreminderteacher != '0') {
            foreach ($teachers as $teacher) {
                $email = $teacher->email;
                $today = Carbon::parse(now($teacher->timezone))->format('Y-m-d');
                $teacherID = $teacher->id;
                $first_name = $teacher->first_name;
                $last_name = $teacher->last_name;
                $teacherName = $first_name . " " . $last_name;

                $sessions = MemberCourseDetails::select('student_id', 'teacher_id', 'teacher_date', 'status', 'class_status', 'teacher_time', 'duration', 'reschedual_from', 'type', 'group_id')
                    ->with('teacher')
                    ->where([['teacher_id', $teacherID], ['teacher_date', $today]])
                    ->whereIn('class_status', ['1', '2'])
                    ->whereIn('status', ['1', '2', '10'])
                    ->orderBy('teacher_time', 'ASC');

                if ($sessions->count() > 0) {
                    $msg = "Your classes today <b>" . $today . "</b><br><br>";
                    $msgw = "*SCHEDULE NOTIFICATION*\nAssalamu Alikum *T $teacherName*\n\n Your classes today " . $today . ":\n";
                    $countery = 1;
                    $make_ups = [];
                    $group_sessions = [];

                    foreach ($sessions->get() as $session) {
                        if (!is_null($session->reschedual_from)) {
                            $make_ups[] = $session;
                        } elseif ($session->type == 3) {
                            $group_sessions[] = $session;
                        } else {
                            $msg .= $countery . " - <b>" . $session->student->name . "</b> - <b>" . $session->duration . "</b> mins (" . date("g:i A", strtotime($session->teacher_time)) . ")<br><br>";
                            $msgw .= $countery . " - *" . $session->student->name . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ")\n\n";
                            $countery++;
                        }
                    }

                    if (count($make_ups) > 0) {
                        $msg .= "<b>Make-up Sessions:</b><br><br>";
                        $msgw .= "*Make-up Sessions:*\n";
                        $countery = 1;
                        foreach ($make_ups as $session) {
                            $msg .= $countery . " - <b>" . $session->student->name . "</b> - <b>" . $session->duration . "</b> mins (" . date("g:i A", strtotime($session->teacher_time)) . ")<br>";
                            $msgw .= $countery . " - *" . $session->student->name . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ")\n";
                            $countery++;
                        }
                    }

                    if (count($group_sessions) > 0) {
                        $msg .= "<b>Group Sessions:</b><br><br>";
                        $msgw .= "*Group Sessions:*\n\n";
                        $countery = 1;
                        foreach ($group_sessions as $group_session) {
                            $msg .= $countery . " - <b>" . $group_session->student->name . "</b> - <b>" . $group_session->duration . "</b> mins (" . date("g:i A", strtotime($group_session->teacher_time)) . ")<br>";
                            $msgw .= $countery . " - *" . $group_session->student->name . "* - *" . $group_session->duration . "* mins (" . date("g:i A", strtotime($group_session->teacher_time)) . ")\n\n";
                            $countery++;
                        }
                    }

                    $msgw .= "Jazaka Allah khyran\n\n*" . system_details()->company_name . "* Support team";
                    $msgs = [
                        "teacher" => $teacherName,
                        'mes' => $msg,
                    ];
                    if ($invoicey->classreminderteacher == '1') {
                        $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Teacher'], ['user_id', $teacher->id]])->get();
                        foreach ($settingsOFUser as $userSetting) {
                            if ($userSetting->key == 'class_reminders_by_whatsapp' && $userSetting->value == '1') {
                                $send->whatsappSender([$teacher->group_id, $teacher->phone], $msgw, "low");
                            }
                            if ($userSetting->key == 'class_reminders_by_email' && $userSetting->value == '1') {
                                Mail::to($email)->queue(new ClassReminderNew($msgs));
                            }
                        }
                    } elseif ($invoicey->classreminderteacher == '2') {
                        // system chat
                    } elseif ($invoicey->classreminderteacher == '3') {
                        $send->whatsappSender([$teacher->group_id, $teacher->phone], $msgw, "low");
                    } elseif ($invoicey->classreminderteacher == '4') {
                        Mail::to($email)->queue(new ClassReminderNew($msgs));
                    }
                }
            }
        }
    }


}
