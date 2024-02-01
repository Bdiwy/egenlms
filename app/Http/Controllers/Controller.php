<?php

namespace App\Http\Controllers;

use DateTimeZone;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use Nette\Utils\DateTime;
use App\Mail\InvoiceEmail;
use App\Mail\ClassReminder;
use App\Models\Stopstudent;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\SystemNotify;
use GuzzleHttp\Psr7\Request;
use App\Models\GroupSessions;
use App\Jobs\SendWhatsAppMessage;
use App\Mail\ClassUpdatesStudents;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Bus\DispatchesJobs;
use GGInnovative\Larafirebase\Facades\Larafirebase;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function sendNotificationWithData($title, $body, $data, $deviceTokens)
    {
        return Larafirebase::withTitle($title)
            ->withBody($body)
            // ->withImage('https://firebase.google.com/images/social.png')
            ->withAdditionalData($data)
            ->withToken($deviceTokens) // You can use also withTopic
            ->sendNotification();
    }

    public function sendNotification($title, $body, $deviceTokens)
    {
        return Larafirebase::withTitle($title)
            ->withBody($body)
            // ->withImage('https://firebase.google.com/images/social.png')
            ->withToken($deviceTokens) // You can use also withTopic
            ->sendNotification();
    }
    /*
    public function sendPrivate($endpoint, $method, $numbers, $message)
    {
        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];

        foreach ($numbers as $phone) {
            $body = [
                "groupName" => $phone,
                "message" => $message
            ];

            $request = new Request($method, $URL_LINK . '/' . $endpoint, $headers, json_encode($body));

            try {
                $client->send($request);
                // $responseBody = $response->getBody()->getContents();
                // return $responseBody;
                return true;
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                // Handle request exception, e.g., log the error or return an error response
                // return false;
                // return 'Request Exception: ' . $e->getMessage();
                if ($e->hasResponse()) {
                    $statusCode = $e->getResponse()->getStatusCode();
                    $responseBody = $e->getResponse()->getBody()->getContents();
                    // Handle different HTTP status codes and return an appropriate response
                    if ($statusCode === 500) {
                        return response()->json(
                            ['error' => 'Internal Server Error'],
                            500
                        );
                    } elseif ($statusCode === 404) {
                        return "404";
                    } else {
                        return response()->json(['error' => 'Unexpected Error'], 500);
                    }
                } else {
                    // No response received (connection refused, timeout, etc.)
                    return response()->json(['error' => 'Connection error'], 500);
                }
            }
        }
    }
*/
    public function sendInvoiceNotificationByAllMethods($parent_id, $invoice_id, $type = null, $paymentType = null)
    {
        $parent = Student::find($parent_id);
        $invoice = Invoice::with('manual_invoices')->find($invoice_id);

        $sendToGroup = $parent->group_id;
        $currency = $parent->currency;

        $parentName = $parent->first_name . ' ' . $parent->last_name;
        $total_fees =  $invoice->price * ($invoice->fees / 100);
        $total_adds = $invoice->additional;
        $total_price = $invoice->price;
        $total_discount = $invoice->percentage;
        if ($invoice->manual_invoices) {
            foreach ($invoice->manual_invoices as $custom_invoice) {
                $total_fees +=  $custom_invoice->price * ($custom_invoice->fees);
                $total_adds += $custom_invoice->additional;
                $total_discount += $custom_invoice->price * $custom_invoice->percentage;
                $total_price += $custom_invoice->price;
            }
        }

        $feesR = !is_null($total_fees) ? "*Fees:* $total_fees $currency\n" : "";
        $additional = !is_null($total_adds) ? "*Additional Fees:* $total_adds $currency\n" : "";
        if (is_null($type)) {
            $header = "Payment Request";
        } else {
            $header = "Payment Reminder";
        }

        switch ($paymentType) {
            case 1:  // paypal
                $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
                break;
            case 2: // stripe
                $payment_route = route('student.pay_strip_invoices', base64_encode($invoice->serial));
                break;
            case null: //check parent payment method (1 => paypal | 2 => stripe)
                if ($parent->payment_method == 1) {
                    $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
                } else {
                    $payment_route = route('student.pay_strip_invoices', base64_encode($invoice->serial));
                }
                break;
            default:
                $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
        }
        $message =
            "*$header*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $total_price $currency\n$feesR" . "$additional" . "*Total:* " . $total_price + $total_fees + $total_adds - $total_discount . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($invoice->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . $payment_route . "\n\n" . system_details()->company_name . " Support team";
        $parentEmail = $parent->email;
        $emailData = [
            "title" => is_null($type) ? 'Invoice Payment Request' : 'Payment Reminder',
            "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
            "parent_name" => $parent->first_name . ' ' . $parent->last_name,
            "persinta" => $total_fees,
            "price" => $total_price . " " . $currency,
            "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
            "additional" => !is_null($total_adds) ? "$total_adds $currency\n" : "",
            "total" => $total_price + $total_fees + $total_adds - $total_discount . " " . $currency,
            "dueDate" => date('jS F, Y', strtotime($invoice->due_date))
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
                    $this->whatsappSender("$sendToGroup", "$message", "low");
                }

                if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                    // parent want invoice to email
                    Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                    return true;
                }
            }
        } elseif ($invoicey->invoice == '2') {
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

    public function sendClassReminderByAllMethods($session_id)
    {

        $session = MemberCourseDetails::with('teacher', 'parent', 'student', 'course_material')->find($session_id);
        $studentName = $session->student->name;
        $studentTime = $session->student_time;
        $teacherName = $session->teacher->first_name . " " . $session->teacher->last_name;

        $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has session after *2 Hours* at: *" . date('h:i A', strtotime($studentTime)) . "* with teacher: *" . $teacherName . "*\n\n*Please be on time*\n\n*" . system_details()->company_name . " Support team*";


        $parent_id = $session->parent->id;
        $sendToGroup = $session->parent->group_id;
        $currency = $session->parent->currency;

        $parentName = $session->parent->first_name . ' ' . $session->parent->last_name;
        $parentEmail = $session->parent->email;

        $emailData = [
            "parentName" => $parentName,
            "studentName" => $studentName,
            "coursename" => $session->course_material->name,
            "date" => $session->student_date,
            "time" => $studentTime,
            "teacherName" => $teacherName,
        ];

        $invoicey = SystemNotify::select('classreminder', 'appnotifiy')->first();
        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $parent_id], ['user_type', '1']])->first();
            if (!is_null($fcmToken)) {
                $this->sendNotification("Class reminder", "You have class after 2 hours", $fcmToken->token);
            }
            UserNotifay::create([
                "user_id" => $parent_id,
                "user_type" => 1,
                "type" => 2,
                "seen" => "0",
                "text" => "You have class after 2 hours",
            ]);
        }

        if ($invoicey->classreminder == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                'user_id',
                $parent_id
            ]])->get();
            foreach ($settingsOFUser as $userSetting) {
                if ($userSetting->key == 'class_reminders_by_whatsapp' && $userSetting->value == '1') {
                    // parent want invoice to whatsapp
                    $this->whatsappSender("$sendToGroup", "$message");
                }

                if ($userSetting->key == 'class_reminders_by_email' && $userSetting->value == '1') {
                    // parent want invoice to email
                    Mail::to($parentEmail)->queue(new ClassReminder($emailData));
                    return true;
                }
            }
        } elseif ($invoicey->classreminder == '2') {
            // system chat
        } elseif ($invoicey->classreminder == '3') {
            // whatsapp
            $this->whatsappSender("$sendToGroup", "$message");
        } elseif ($invoicey->classreminder == '4') {
            // email
            Mail::to($parentEmail)->queue(new ClassReminder($emailData));
            return true;
        }
    }

    public function sendClassUpdateByAllMethodsToStudent($session_id, $type, $newData = null, $newTime = null)
    {
        // $type must in [1=>waiting, 2=>running, 3=>cancel, 4=>absent, 5=>end class]
        $session = MemberCourseDetails::with('teacher', 'parent', 'student', 'course_material')->find($session_id);
        $studentName = $session->student->name;
        $studentTime = $session->student_time;
        $teacherName = $session->teacher->first_name . " " . $session->teacher->last_name;
        $parent_id = $session->parent->id;
        $sendToGroup = $session->parent->group_id;
        $parentName = $session->parent->first_name . ' ' . $session->parent->last_name;
        $parentEmail = $session->parent->email;

        $AppMessage = '';
        $whatsappMessage = '';
        $emailMessage = '';
        if ($type == "1") {
            // teacher is waiting
            $AppMessage = "Hurry up, Teacher is waiting for you in class room "; # waiting
            $whatsappMessage = "Assalam Alaikum \n*Class reminder*\n\nTeacher " . $teacherName . " *is waiting " . $studentName . "* in class room Please hurry and join the class*\n\n" . system_details()->company_name . " Support team*";
            $emailMessage = "Teacher " . $teacherName . " is waiting " . $studentName . "* in class room Please hurry and join the class";
        } elseif ($type == "3") {
            // teacher canceled class
            $AppMessage = "Session has been canceled"; # cancel
            $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be made up at *$newData " . date('h:i A', strtotime($newTime)) . "* Please be in time\n\njazakallah khayrn";
            $emailMessage = "DETAILS OF LESSON<br>The session of <b>$studentName</b> at <b>$studentTime</b> is marked as canceled it will be made up at $newData " . date('h:i A', strtotime($newTime)) . " Please be in time<br>jazakallah khayrn";
        } elseif ($type == "4") {
            // teacher marked session as absent
            $AppMessage = "Session has been marked as absent by student"; # absent student
            $whatsappMessage = "*DETAILS OF LESSON*\n\nSession has been marked as absent by student " . $studentName . " at " . $studentTime . " (student time))\n\n" . system_details()->company_name . " Support team*";
            $emailMessage = "Session has been marked as absent by student " . $studentName . " at " . $studentTime . " (student time))\n\n" . system_details()->company_name . " Support team*";
        } elseif ($type == "5") {
            // $whatsappMessage = "*DETAILS OF LESSON*\n\n*Student Name:* $studentName\n*Course:* $coursename\n*Lesson Summary:* $request->summary\n---------------\n*Homework Details:* $request->homework" . system_details()->company_name . " Support team*";

            // teacher ended class
            $AppMessage = "Class with teacher" . $teacherName . " has ended"; # end class
            $whatsappMessage = "Assalam Alaikum \n*Class Update*\n\nClass with teacher " . $teacherName . " and student " . $studentName . " has ended*\n\n" . system_details()->company_name . " Support team*";
            $emailMessage = "Assalam Alaikum \n*Class Update*\n\nClass with teacher " . $teacherName . " and student " . $studentName . " has ended*\n\n" . system_details()->company_name . " Support team*";
        } else {
            // nothing
            return false;
        }


        $emailData = [
            "parentName" => $parentName,
            "studentName" => $studentName,
            "message" => $emailMessage,
            "teacherName" => $teacherName,
        ];

        $invoicey = SystemNotify::select('class_updates', 'appnotifiy')->first();
        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $parent_id], ['user_type', '1']])->first();
            if (!is_null($fcmToken)) {

                $this->sendNotification("Class notification", $AppMessage, $fcmToken->token);
            }
            UserNotifay::create([
                "user_id" => $parent_id,
                "user_type" => 1,
                "type" => 3,
                "seen" => "0",
                "text" => $AppMessage,
            ]);
        }

        if ($invoicey->class_updates == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                'user_id',
                $parent_id
            ]])->get();
            foreach ($settingsOFUser as $userSetting) {
                if ($userSetting->key == 'class_updates_by_whatsapp' && $userSetting->value == '1') {
                    // parent want invoice to whatsapp
                    $this->whatsappSender("$sendToGroup", "$whatsappMessage");
                }

                if ($userSetting->key == 'class_updates_by_email' && $userSetting->value == '1') {
                    // parent want invoice to email
                    Mail::to($parentEmail)->queue(new ClassUpdatesStudents($emailData));
                    return true;
                }
            }
        } elseif ($invoicey->class_updates == '2') {
            // system chat
        } elseif ($invoicey->class_updates == '3') {
            // whatsapp
            $this->whatsappSender("$sendToGroup", "$whatsappMessage");
        } elseif ($invoicey->class_updates == '4') {
            // email
            Mail::to($parentEmail)->queue(new ClassUpdatesStudents($emailData));
            return true;
        }
    }

    public function whatsappSender($groupID, $message, $priority = 'low', $mustPrivate = false)
    {
        try {
            if (!$mustPrivate) {

                $isGroup = system_details()->send_group;

                if ($isGroup == 1) {
                    $sendTo = "send-group-message";
                } else {
                    $sendTo = "send-message";
                }
            } else {
                $sendTo = "send-message";
            }
            dispatch(new SendWhatsAppMessage($groupID, $message, $sendTo, "POST"))->onQueue($priority);
            return true; // Job dispatch succeeded
        } catch (\Exception $e) {
            // Log or handle the exception if needed
            return false; // Job dispatch failed
        }
    }

    function updateTimeZone($id, $updated_country, $updated_city, $updated_timezone, $updated_timezone_diff, $type, $pin_who = 'student')
    {
        $system_tz = system_tz();
        $now_datetime = Carbon::now()->format('Y-m-d');

        switch ($type) {
            case 'parent':
                $user = Student::findOrFail($id);
                $sessions = MemberCourseDetails::where('parent_id', $id)
                    ->whereDate('admin_date', '>=', $now_datetime)
                    ->get();
                $sessions = $sessions->merge(GroupSessions::with(['member_course_session' => function ($query) {
                    $query->select('id', 'teacher_id');
                }])->where('parent_id', $id)->whereDate('student_date', '>=', Carbon::parse($now_datetime)->setTimezone($user->timezone))->get());
                $route = 'management.editTimeZoneParent';
                break;
            case 'teacher':
                $user = Teacher::findOrFail($id);
                $sessions = MemberCourseDetails::where('teacher_id', $id)
                    ->whereDate('teacher_date', '>=', Carbon::parse($now_datetime)->setTimezone($user->timezone))
                    ->get();
                $route = 'management.teachers.show';
                $teacher_tz = teacher_tz($id);
                break;
            case 'admin':
                $user = Setting::findOrFail($id);
                $sessions = MemberCourseDetails::whereDate('admin_date', '>=', $now_datetime)
                    ->get();
                $route = 'management.home';
                break;
            default:
                break;
        }


        DB::beginTransaction();

        if ($type == 'parent' || $type == 'teacher') {
            if ($user->timezone_diff == $updated_timezone_diff) {
                $user->update([
                    'country' => $updated_country,
                    'city' => $updated_city,
                    'timezone' => $updated_timezone,
                ]);
                return redirect()->route($route, $id)->with('success', 'Timezone difference is the same. User Timezone Updated Successfully');
            }
            $user->update([
                'country' => $updated_country,
                'city' => $updated_city,
                'timezone' => $updated_timezone,
                'timezone_diff' => $updated_timezone_diff,
            ]);
        } else {
            $user->update([
                'timezone' => $updated_timezone,
            ]);
        }

        // return $sessions;

        foreach ($sessions as $session) {

            if ($type == 'parent') {
                $session_datetime = $session->student_date . " " . $session->student_time;
            } else if ($type == 'teacher') {
                $session_datetime = $session->teacher_date . " " . $session->teacher_time;
            } else {
                $session_datetime = $session->admin_date . " " . $session->admin_time;
            }

            if ($type == 'student')
                $newAdminTimeDate = convertTimeZone($session_datetime, $updated_timezone, $system_tz);
            else if ($type == 'admin')
                $newAdminTimeDate = convertTimeZone($session_datetime, $system_tz, $updated_timezone);

            if ($type != 'admin') {
                if (is_null($session->group_id) && $type == 'student') {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $updated_timezone, teacher_tz($session->teacher_id));
                } else if ($type == 'teacher') {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $teacher_tz, $updated_timezone);
                } else {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $updated_timezone, teacher_tz($session->member_course_session->teacher_id));
                }
            }

            if ($type == 'student') {
                $result = checkAvailablitiyTeacher($session->teacher_id, $newTeacherTimeDate, $session->duration);
                if (!$result[0]) {
                    DB::rollback();
                    return redirect()->route($route, $id)->with('danger', $result[1]);
                }
            }

            if ($type == 'parent') {
                if (is_null($session->teacher_id) && is_null($session->member_course_session->teacher_id)) {
                    $updated_data = [
                        'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                        'admin_time' =>  date('H:i', strtotime($newAdminTimeDate)),
                    ];
                } else {
                    $updated_data = [
                        'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                        'admin_time' =>  date('H:i', strtotime($newAdminTimeDate)),
                        'teacher_date' => date('Y-m-d', strtotime($newTeacherTimeDate)),
                        'teacher_time' => date('H:i', strtotime($newTeacherTimeDate)),
                    ];
                }
            } else if ($type == 'teacher') {
                $updated_data = [
                    'teacher_date' => date('Y-m-d', strtotime($newTeacherTimeDate)),
                    'teacher_time' => date('H:i', strtotime($newTeacherTimeDate)),
                ];
            } else {
                $updated_data = [
                    'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                    'admin_time' =>  date('H:i', strtotime($newAdminTimeDate)),
                ];
            }

            if (is_null($session->group_id) || $type == 'teacher') {
                MemberCourseDetails::find($session->id)->update($updated_data);
            } else {
                $group_session = MemberCourseDetails::find($type != 'admin' ? $session->member_course_session->id : $session->id);
                $group_session->update($updated_data);
            }
        }
        DB::commit();
        return redirect()->route($route, $id)->with('success', 'Information updated successfully.');
    }

    static public function getReturningStundents($from_date = null, $to_date = null)
    {
        if (is_null($from_date) && is_null($to_date)) {
            $from_date = Carbon::parse(now(system_tz()))->format('Y-m-d');
            $to_date = Carbon::parse(now(system_tz()))->addDays(7)->format('Y-m-d');
        }

        $returning = Stopstudent::whereBetween('returned_at', [$from_date, $to_date])
            ->orderBy('returned_at')
            ->where('status', '1');

        return $returning;
    }


    # --------------------uploadFiles------------------
    public function uploadFile($file, $foldername)
    {

        $fileName = str_replace(' ', '_', time() . '_' . $file->getClientOriginalName());
        $filePath = $file->storeAs($foldername, $fileName, 'public');
        // $file->move(public_path('storage/library'));
        return $filePath;
    }

    # --------------------successResponse------------------
    public function successResponse($data, $message = NULL)
    {
        $response = array(
            'status'  => TRUE,
            'message' => $message,
            'data'    => $data
        );
        return response()->json($response, 200);
    }

    #------------------ format error----------------
    public function formatErrors($errors)
    {
        $stringError = "";
        for ($i = 0; $i < count($errors->all()); $i++) {
            $stringError = $stringError . $errors->all()[$i];
            if ($i != count($errors->all()) - 1) {
                $stringError = $stringError . '\n';
            }
        }
        return $stringError;
    }

    # --------------------errorResponse------------------
    public function errorResponse($errors, $data = NULL)
    {
        $response = array(
            'status'  => FALSE,
            'message' => $errors,
            'data'    => $data
        );
        return response()->json($response);
    }

    # --------------------convert string to UTC time zone------------------
    function convertTimeToUTCzone($str, $userTimezone, $format = 'Y-m-d H:i')
    {

        $new_str = new DateTime($str, new DateTimeZone($userTimezone));
        $new_str->setTimeZone(new DateTimeZone('UTC'));
        return $new_str->format($format);
    }
}
