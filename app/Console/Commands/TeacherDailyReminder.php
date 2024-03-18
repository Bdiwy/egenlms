<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
use App\Models\MemberCourseDetails;
use App\Models\Teacher;
use Carbon\Carbon;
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

        $teachers = Teacher::select('id', 'first_name', 'last_name','timezone', 'group_id', 'phone')->where('status', 'Active')->get();
        $send = new Controller;
        foreach ($teachers as $teacher) {
            $today = Carbon::parse(now($teacher->timezone))->format('Y-m-d');
            $teacherID = $teacher->id;
            $first_name = $teacher->first_name;
            $last_name = $teacher->last_name;

            $sessions = MemberCourseDetails::select('student_id', 'teacher_date', 'teacher_time', 'duration', 'reschedual_from', 'type', 'group_id')->with('student')
                ->where([['teacher_id', $teacherID], ['teacher_date', $today]])
                ->whereIn('class_status', ['1', '2'])
                ->whereIn('status', ['1', '2', '10'])
                ->orderBy('teacher_time', 'ASC');

            if ($sessions->count() > 0) {

                $msg = "*SCHEDULE NOTIFICATION*\r\nAsalamo alikum *T-" . $first_name . ' ' . $last_name . "*\r\n\nYour classes today *" . $today . ":*\r\n\r";

                $countery = 1;
                $make_ups = [];
                $group_sessions = [];
                foreach ($sessions->get() as $session) {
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

                $msg .= "\r\nJazaka Allah khyran\r\n\r\n" . system_details()->company_name . " Support team";

                $send->whatsappSender([$teacher->group_id,$teacher->phone], "$msg", "low");
            }
        }
    }
}
