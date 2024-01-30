<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\fmcToken;
use Carbon\CarbonPeriod;
use App\Mail\InvoiceEmail;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Mail;

class InvoiceDaySender extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:daily_sender';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily invoices';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = date('d');

        $parents = Student::with(['member_course' => function ($query) {
            $query->whereIn('status', ['1', '2']);
        }])->where('invoice_day', $today)->get();

        foreach ($parents as $parent) {
            try {
                DB::beginTransaction();
                if ($parent->member_course->isNotEmpty()) {
                    foreach ($parent->member_course as $course) {
                        $member_course_ids = [];
                        // create new invoice
                        $price = $course->parent->hour_rate * $course->parent->total_hour;
                        $sendToGroup = $course->parent->group_id;
                        $currency = $course->parent->currency;

                        $prfix = substr(system_details()->company_name, 0, 2);
                        $serialNumber = $prfix . random_int(10000, 99999);
                        while (Invoice::where('serial', $serialNumber)->exists()) {
                            $serialNumber = $prfix . random_int(10000, 99999);
                        }
                        $invoice = new Invoice();
                        $invoice->serial = $serialNumber;
                        $invoice->price = $price;
                        $invoice->currency = $currency;
                        $invoice->status = 0;
                        $invoice->due_date = date('Y-m-d', time());
                        $invoice->getway = $course->parent->payment_method ?? 1;
                        $invoice->parent_id = $course->parent_id;
                        $invoice->save();

                        // renew course
                        MemberCourse::find($course->id)->update([
                            'status' => '5',
                        ]);
                        MemberCourseDetails::where('member_course_id', $course->id)->update([
                            'class_status' => '5',
                        ]);
                        # 1-> Non-Recurring ## 2-> Recurring
                        if ($parent->invoice_type == '2') {
                            // is recurring
                            $prfix = substr(system_details()->company_name, 0, 2);
                            $serialNumber__course = $prfix . random_int(10000, 99999);
                            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                                $serialNumber__course = $prfix . random_int(10000, 99999);
                            }
                            $new_course = MemberCourse::find($course->id)->replicate();
                            $new_course->serial = $serialNumber__course;
                            $new_course->status = '2';
                            $new_course->has_invoice = '0';
                            $new_course->save();

                            $last_session = MemberCourseDetails::latest('admin_date')->where('member_course_id', $course->id)->first();  # last session in previous course
                            $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
                            $last_session__date = $last_session->student_date; # date of last session
                            $searchValue = $last_session__day;
                            $collection = json_decode($course->schedule, true);

                            $nextValue = null;
                            $found = false;
                            foreach ($collection as $item) {
                                if ($found) {
                                    $nextValue = $item['value'];
                                    break;
                                }
                                if (
                                    $item['value'] === $searchValue
                                ) {
                                    $found = true;
                                }
                            }
                            if ($nextValue !== null) {
                                // return "Next value after '$searchValue' is: $nextValue";
                                $next_schedual__day = day_code($nextValue);
                                $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date
                                $targetDay = $next_schedual__day;
                                $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                                $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                                $new_date_of_makup = $firstSundayAfter->toDateString();
                                $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                                $new_course->start_date = $new_course_will_started_at;
                            } else {
                                // return "No value found after '$searchValue' ". end($collection)['value'];
                                $next_schedual__day = day_code(reset($collection)['value']);
                                $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date
                                $targetDay = $next_schedual__day;
                                $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                                $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                                $new_date_of_makup = $firstSundayAfter->toDateString();
                                $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                                $new_course->start_date = $new_course_will_started_at;
                            }

                            $startDate = Carbon::createFromFormat('Y-m-d', $new_course_will_started_at); # start date of course getting from user
                            $invoice_date = Carbon::now()->setDay($parent->invoice_day)->subDay(1);
                            if ($startDate->diffInDays($invoice_date, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                                $invoice_date->addMonth(1);
                            }
                            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $invoice_date->format('Y-m-d'));
                            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
                            $arry_of_dates = [];
                            $final_schedual = [];
                            foreach ($dates as $index => $date) {
                                $first_section = explode(
                                    ',',
                                    $date
                                );
                                $date = explode(' ', $first_section[0]);
                                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

                            }
                            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                                foreach ($collection as $index2 => $sched) {
                                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                                    if ($contains == true) {
                                        $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                        $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                        $final_schedual[$index1]['time'] = $sched['time'];
                                        $final_schedual[$index1]['duration'] = $sched['duration'];
                                    }
                                }
                            }
                            $teacher_id = $course->teacher_id;
                            $teacher_tz = teacher_tz($teacher_id); # get tz from DB
                            $parent_tz  = $parent->timezone; # get parent tz from DB
                            $system_tz  = system_tz(); # get system tz from DB
                            foreach ($final_schedual as $schedual_item) {

                                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                                $time =  date("H:i", strtotime($schedual_item['time']));

                                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                                $duration = $schedual_item['duration'];
                                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                                if ($checkTeacher[0]) {
                                    # this is mean no classes found in this date and time according to teacher
                                    $classesinputs['parent_id']             = $parent->id;
                                    $classesinputs['student_id']            = $course->family_member_id;
                                    $classesinputs['teacher_id']            = $teacher_id;
                                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                                    $classesinputs['student_date']          = $student_time;
                                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                                    $classesinputs['student_time']          = $student_time;
                                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                                    $classesinputs['day']                   = day_code($schedual_item['name']);
                                    $classesinputs['duration']              = $duration;
                                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                                    $classesinputs['class_status']          = 2; # Status of payment (course status)
                                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                                    $classesinputs['active_course_id']      = $course->course_id;
                                    $classesinputs['member_course_id']      = $new_course->id;
                                    MemberCourseDetails::create($classesinputs);
                                }
                            }
                            $new_course->has_invoice = $invoice->id;
                            $new_course->save();
                            $member_course_ids[] = $new_course->id;
                        }


                        $invoice->member_course_id = $member_course_ids;
                        $invoice->save();

                        $parentName = $parent->first_name . ' ' . $parent->last_name;
                        $total_fees =  $price * $parent->fees;
                        $feesR = !is_null($total_fees) ? "*Fees:* $total_fees $currency\n" : "";

                        $header = "Payment Reminder";

                        if ($parent->payment_method == 2) {
                            $payment_route = route('student.pay_strip_invoices', base64_encode($serialNumber));
                        } else {
                            $payment_route = route('student.pay_invoices', base64_encode($serialNumber));
                        }

                        $message =
                            "*$header*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $price $currency\n$feesR" . "*Total:* " . $price + $total_fees . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($invoice->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . $payment_route . "\n\n" . system_details()->company_name . " Support team";

                        $parentEmail = $parent->email;
                        $emailData = [
                            "title" => 'Invoice Payment Request',
                            "link" => $payment_route,
                            "parent_name" => $parent->first_name . ' ' . $parent->last_name,
                            "persinta" => $total_fees,
                            "price" => $price . " " . $currency,
                            "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
                            "additional" => null,
                            "total" => $price + $total_fees . " " . $currency,
                            "dueDate" => $invoice->due_date,
                        ];

                        $invoicey = SystemNotify::select('invoice', 'appnotifiy')->first();
                        if ($invoicey->appnotifiy == '1') {
                            // is push notification
                            # 1=>student {||} 2=>teacher
                            $fcmToken = fmcToken::select('token')->where([['user_id', $parent->id], ['user_type', '1']])->first();
                            if (!is_null($fcmToken)) {
                                $this->sendNotification("Invoice", "Unpaid Invoice", $fcmToken->token);
                            }
                            UserNotifay::create([
                                "user_id" => $parent->id,
                                "user_type" => 1,
                                "type" => 1,
                                "seen" => "0",
                                "text" => route('student.pay_invoices', base64_encode($invoice->serial)),
                            ]);
                        }

                        if ($invoicey->invoice == '1') {
                            // as parent profile
                            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                                'user_id',
                                $parent->id
                            ]])->get();
                            foreach ($settingsOFUser as $userSetting) {
                                if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value == '1') {
                                    // parent want invoice to whatsapp
                                    return $this->whatsappSender("$sendToGroup", "$message", "low");
                                }

                                if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                                    // parent want invoice to email
                                    Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                                    return true;
                                }
                            }
                        } elseif (
                            $invoicey->invoice == '2'
                        ) {
                            // system chat
                        } elseif ($invoicey->invoice == '3') {
                            // whatsapp
                            $this->whatsappSender("$sendToGroup", "$message");
                        } elseif ($invoicey->invoice == '4') {
                            // email
                            Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                            return true;
                        }
                    }
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                // save exception
            };
        }
    }
}
