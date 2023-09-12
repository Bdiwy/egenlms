<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\Whatsapp_sender;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;

class AutoreminderController extends Controller
{
    public function classReminder()
    {
        $now = Carbon::now(system_tz());
        $twoHoursBefore = $now->copy()->subHours(2);

        $sessions = MemberCourseDetails::select('parent_id', 'teacher_id', 'student_id', 'student_time')
            ->whereIn([['class_status', ['1', '2']], ['status', ['1', '2', '10']]])
            ->whereDate('admin_date', $now->toDateString())
            ->whereTime('admin_time', '>=', $twoHoursBefore->toTimeString())
            ->get();

        // $sessions = MemberCourseDetails::select('parent_id', 'teacher_id', 'student_id', 'student_time')->where('type','1')->get();

        foreach ($sessions as $session) {
            $studentName = student_name($session->student_id);
            $parentData = Student::select('group_id', 'phone')->where('id', $session->parent_id)->first();
            $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has session after *2 Hours* at: *" . date('h:i A', strtotime($session->student_time)) . "* with teacher: *" . teacher_name($session->teacher_id) . "*\n\n*Please be on time*\n\n*" . system_details()->company_name . " Support team*";

            Whatsapp_sender::create([
                'is_private' => '0',
                'group_id' => $parentData->group_id,
                'number' => $parentData->phone,
                'alt_group' => system_details()->group_id,
                'message' => $message
            ]);
        }
    }

    public function teacherSchedual()
    {
        $now = Carbon::now(system_tz());
        if ($now->format('H:i') === '00:00') {

            $teachers = Teacher::select('id', 'first_name', 'last_name', 'group_id', 'phone')->where('status', 'Active')->get();

            foreach ($teachers as $teacher) {
                $teacherID = $teacher->id;
                $first_name = $teacher->first_name;
                $last_name = $teacher->last_name;

                $sessions = MemberCourseDetails::select('student_id', 'teacher_time', 'duration')
                    ->where('teacher_id', $teacherID)
                    ->whereDate('teacher_date', $now->toDateString())
                    ->whereIn('class_status', ['1', '2'])
                    ->whereIn('status', ['1', '2', '10']);

                if ($sessions->count() > 0) {

                    $msg = "*SCHEDULE NOTIFICATION*\r\nAsalamo alikum *" . $first_name . ' ' . $last_name . "*\r\nYour classes today *" . date("d-m-Y", time()) . "*\r\n\r\n";

                    $countery = 1;
                    foreach ($sessions->get() as $session) {
                        $msg .= $countery++ . " - " . "*" . student_name($session->student_id) . "* - *" . $session->duration . "* mins (" . date("g:i A", strtotime($session->teacher_time)) . ")\r\n";
                    }

                    $msg .= "\r\nJazaka Allah khyran\r\n\r\n" . system_details()->company_name . " Support team";

                    Whatsapp_sender::create([
                        'is_private' => '0',
                        'group_id' => $teacher->group_id,
                        'number' => $teacher->phone,
                        'alt_group' => system_details()->group_id,
                        'message' => $msg
                    ]);
                }
            }
        }
    }

    public function teacherLate()
    {
        $now = Carbon::now(system_tz());
        $newTime = $now->copy()->subMinutes(3);
        $time = $newTime->format('H:i:00');
        $sessions = MemberCourseDetails::select('id', 'student_id', 'teacher_id')
            ->whereDate('admin_date', $now->toDateString())
            ->whereIn('class_status', ['1', '2'])
            ->whereTime('admin_time', $time)
            ->where([['teacher_reminder_at', null], ['status', '1']]);
        foreach ($sessions->get() as $session) {
            $teacher = Teacher::select('first_name', 'last_name', 'phone', 'group_id')->where('id', $session->teacher_id)->first();
            $teacherName = $teacher->first_name . ' ' . $teacher->last_name;
            $teacherPhone = $teacher->phone;
            $teacherGroup = $teacher->group_id;
            $studentName = student_name($session->student_id);

            $msg = "*CLASS REMINDER*\r\n\r\n*Teacher Name:* " . $teacherName . "\r\n*Student Name:* " . $studentName . "\r\n============\r\nIt is to inform you that you have a class and you did not join yet.\r\n*You are 3 minutes late now.*\r\nKindly use the following link to login your account:\r\n" . route('teacher.home') . "\r\nJazakaAllah\r\n" . system_details()->company_name . " Support Team";
            Whatsapp_sender::create([
                'is_private' => '0',
                'group_id' => $teacherGroup,
                'number' => $teacherPhone,
                'alt_group' => system_details()->group_id,
                'message' => $msg
            ]);
            MemberCourseDetails::find($session->id)->update(['teacher_reminder_at' => $now->format('Y-m-d H:i')]);
        }
    }

    public function invoiceReminder ()
    {
        $dateAfterDays = Carbon::now(system_tz());
        $invoices = Invoice::select('id','created_at', 'reminder_at')->where('status','0')->get();

        foreach ($invoices as $invoice) {
            Carbon::parse($invoice->created_at)->addDays(3);
            if (is_null($invoice->reminder_at)) {
                if (Carbon::parse($invoice->created_at)->addDays(3) <= $dateAfterDays) {

                    DB::table('invoices')
                        ->where('id', $invoice->id)
                        ->update(['reminder_at' => Carbon::now(system_tz())]);
                }
            } else {
                if (Carbon::parse($invoice->reminder_at)->addDays(3) <= $dateAfterDays) {

                    DB::table('invoices')
                        ->where('id', $invoice->id)
                        ->update(['reminder_at' => Carbon::now(system_tz())]);
                }
            }
        }



    }
}
