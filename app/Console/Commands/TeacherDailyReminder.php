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
        // // delete backup files
        // $path = public_path('DBbackup');
        // try {
        //     $it = new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS);
        //     $files = new RecursiveIteratorIterator($it,
        //         RecursiveIteratorIterator::CHILD_FIRST);
        //     foreach($files as $file) {
        //         if ($file->isDir()){
        //             rmdir($file->getPathname());
        //         } else {
        //             unlink($file->getPathname());
        //         }
        //     }
        // } catch (UnexpectedValueException) { // folder not found
        // }
        // //end deletion


        // $tz = system_tz();

        $teachers = Teacher::select('id', 'first_name', 'last_name', 'timezone', 'group_id', 'phone', 'email',)->where('status', 'Active')->get();

        $send = new Controller;
        $invoicey = SystemNotify::select('classreminderteacher')->first();
        if ($invoicey->classreminderteacher != '0') {
            foreach ($teachers as $teacher) {
                $email = $teacher->email;
                $today = Carbon::parse(now($teacher->timezone))->format('Y-m-d');
                $teacherID = $teacher->id;
                $first_name = $teacher->first_name;
                $last_name = $teacher->last_name;
                $teacherName =  $first_name . " " . $last_name;
                $sessions = MemberCourseDetails::select('student_id', 'teacher_id', 'teacher_date', 'status', 'class_status', 'teacher_time', 'duration', 'reschedual_from', 'type', 'group_id')
                    ->with('teacher')
                    ->where([['teacher_id', $teacherID], ['teacher_date', $today]])
                    ->whereIn('class_status', ['1', '2'])
                    ->whereIn('status', ['1', '2', '10'])
                    ->orderBy('teacher_time', 'ASC');
                if ($sessions->count() > 0) {
                    $msg = "*SCHEDULE NOTIFICATION*\r\nAsalamo alikum *T-" . $teacherName . "*\r\n\nYour classes today *" . $today . ":*\r\n\r";
                    $countery = 1;
                    $make_ups = [];
                    $group_sessions = [];
                    foreach ($sessions->get() as $session) {
                        $msg .= $countery++ . " - " . "*" . $session->student->name
                            . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time))
                            . ") \r\n";
                        $msgs = [
                            "student" => $session->student->name,
                            "duration" => $session->duration,
                            "time" => date("g:i A", strtotime($session->student_time)),
                            'mes' => $msg,
                        ];
                        if (!is_null($session->reschedual_from)) {
                            $make_ups[] = $session;
                        } else if ($session->type == 3) {
                            $group_sessions[] = $session;
                        } else {
                            $msg .= $countery++ . " - " . "*" . $session->student->name . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ") \r\n\n";
                        }
                    }

                    if (count($make_ups) > 0) {
                        $msg .= "*Make-up Sessions:*\n";
                        $countery = 1;
                        foreach ($make_ups as $session) {
                            $msg .= $countery++ . " - " . "*" . $session->student->name . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ")\r\n";
                        }
                    }
                    if (count($group_sessions) > 0) {
                        $msg .= "*Group Sessions:*\n";
                        $countery = 1;
                        foreach ($group_sessions as $group_session) {
                            $msg .= $countery++ . " - " . "*" . $group_session->student->name . "* - *" . $group_session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ")\r\n";
                        }
                    }

                    $msg .= "\r\nJazaka Allah khyran\r\n\r\n*" . system_details()->company_name . "* Support team";


                    if ($invoicey->classreminderteacher == '1') {
                        // as user profile

                        $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Teacher'], [
                            'user_id', $teacher->id
                        ]])->get();
                        foreach ($settingsOFUser as $userSetting) {
                            if ($userSetting->key == 'class_reminders_by_whatsapp' && $userSetting->value == '1') {
                                // user want invoice to whatsapp
                                $this->whatsappSender([$teacher->group_id, $teacher->phone], "$msg", "low");
                            }
                            if ($userSetting->key == 'class_reminders_by_email' && $userSetting->value == '1') {
                                // user want invoice to email

                                Mail::to($email)->queue(new ClassReminderNew($msgs));
                                return true;
                            }
                        }
                    } elseif ($invoicey->classreminderteacher == '2') {
                        // system chat

                    } elseif ($invoicey->classreminderteacher == '3') {
                        // whatsapp

                        $this->whatsappSender([$teacher->group_id, $teacher->phone], "$msg", "low");
                    } elseif ($invoicey->classreminderteacher == '4') {
                        // dd( $msgs);
                        Mail::to($email)->queue(new ClassReminderNew($msgs));
                        return true;
                    }
                    // $msg .= $countery++ . " - " . "*" . $session->student->name . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ") \r\n\n";

                    // $send->whatsappSender([$teacher->group_id,$teacher->phone], "$msg", "low");
                }
            }
        }
    }
}
