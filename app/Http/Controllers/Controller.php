<?php

namespace App\Http\Controllers;

use App\Mail\ClassUpdatesStudents;
use DateTimeZone;
use GuzzleHttp\Client;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\fmcToken;
use Nette\Utils\DateTime;
use App\Mail\InvoiceEmail;
use App\Mail\ClassReminder;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\SystemNotify;
use GuzzleHttp\Psr7\Request;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use GGInnovative\Larafirebase\Facades\Larafirebase;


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

    public function sendPrivate($endpoint, $method, $numbers, $message)
    {
        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];

        foreach ($numbers as $phone) {
            $body = [
                "number" => $phone,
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

    public function sendInvoiceNotificationByAllMethods($parent_id, $invoice_id, $type = null)
    {
        $parent = Student::find($parent_id);
        $invoice = Invoice::find($invoice_id);

        $sendToGroup = $parent->group_id;
        $currency = $parent->currency;

        $parentName = $parent->first_name . ' ' . $parent->last_name;
        $persinta =  $invoice->price * ($invoice->fees / 100);
        $feesR = !is_null($invoice->fees) ? "*Fees:* ($invoice->fees %) $persinta $currency\n" : "";
        $additional = !is_null($invoice->additional) ? "*Additional Fees:* $invoice->additional $currency\n" : "";
        if (is_null($type)) {
            $message = "*Monthly Payment Request*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $invoice->price $currency\n$feesR" . "$additional" . "*Total:* " . $invoice->price + $invoice->fees + $invoice->additional . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($invoice->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . route('student.pay_invoices', base64_encode($invoice->serial)) . "\n\n" . system_details()->company_name . " Support team";
        } else {
            $message = "*Payment Reminder*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $invoice->price $currency\n$feesR" . "$additional" . "*Total:* " . $invoice->price + $invoice->fees + $invoice->additional . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($invoice->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . route('student.pay_invoices', base64_encode($invoice->serial)) . "\n\n" . system_details()->company_name . " Support team";
        }
        $parentEmail = $parent->email;
        $emailData = [
            "title" => is_null($type) ? 'Invoice Payment Request' : 'Payment Reminder',
            "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
            "parent_name" => $parent->first_name . ' ' . $parent->last_name,
            "persinta" => $invoice->price * ($invoice->fees / 100),
            "price" => $invoice->price . " " . $currency,
            "feesR" => !is_null($invoice->fees) ? "($invoice->fees %) $persinta $currency\n" : "",
            "additional" => !is_null($invoice->additional) ? "$invoice->additional $currency\n" : "",
            "total" => $invoice->price + $invoice->fees + $invoice->additional . " " . $currency,
            "dueDate" => date('jS F, Y', strtotime($invoice->due_date))
        ];

        $invoicey = SystemNotify::select('invoice', 'appnotifiy')->first();
        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $parent], ['user_type', '1']])->first();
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
                    $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

                    if ($datainvoice === '404') {
                        $ffret = $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                    }
                    if ($datainvoice === true || $ffret === true) {
                        return true;
                    }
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
            $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

            if ($datainvoice === '404') {
                $ffret = $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
            }
            if ($datainvoice === true || $ffret === true) {
                return true;
            }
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
                    $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

                    if ($datainvoice === '404') {
                        $ffret = $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                    }
                    if ($datainvoice === true || $ffret === true) {
                        return true;
                    }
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
            $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

            if ($datainvoice === '404') {
                $ffret = $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
            }
            if ($datainvoice === true || $ffret === true) {
                return true;
            }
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
            // teacher is cancel class
            $AppMessage = "Hurry up, Teacher is waiting you in class room "; # waiting

            $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be made up at *$newData " . date('h:i A', strtotime($newTime)) . "* Please be in time\n\njazakallah khayrn";

            $emailMessage = "DETAILS OF LESSON<br>The session of <b>$studentName</b> at <b>$studentTime</b> is marked as canceled it will be made up at $newData " . date('h:i A', strtotime($newTime)) . " Please be in time<br>jazakallah khayrn";
        } elseif ($type == "4") {
            // teacher make session as absent
            $AppMessage = "Hurry up, Teacher is waiting you in class room "; # waiting
            $whatsappMessage = "Assalam Alaikum \n*Class reminder*\n\nTeacher " . $teacherName . " *is waiting " . $studentName . "* in class room Please hurry and join the class*\n\n" . system_details()->company_name . " Support team*";
            $emailMessage = "Teacher " . $teacherName . " is waiting " . $studentName . "* in class room Please hurry and join the class";
        } elseif ($type == "5") {
            // teacher end the class
            $AppMessage = "Hurry up, Teacher is waiting you in class room "; # waiting
            $whatsappMessage = "Assalam Alaikum \n*Class reminder*\n\nTeacher " . $teacherName . " *is waiting " . $studentName . "* in class room Please hurry and join the class*\n\n" . system_details()->company_name . " Support team*";
            $emailMessage = "Teacher " . $teacherName . " is waiting " . $studentName . "* in class room Please hurry and join the class";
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
                    $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$whatsappMessage");

                    if ($datainvoice === '404') {
                        $ffret = $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$whatsappMessage");
                    }
                    if ($datainvoice === true || $ffret === true) {
                        return true;
                    }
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
            $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$whatsappMessage");

            if ($datainvoice === '404') {
                $ffret = $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$whatsappMessage");
            }
            if ($datainvoice === true || $ffret === true) {
                return true;
            }
        } elseif ($invoicey->class_updates == '4') {
            // email
            Mail::to($parentEmail)->queue(new ClassUpdatesStudents($emailData));
            return true;
        }
    }

    public function whatsappSender($endpoint, $method, $groupID, $message)
    {

        // if (!$this->isServerRunning()) {
        //     // Server is not running, handle accordingly
        //     return "505";
        // }

        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $body = [
            "groupName" => $groupID,
            "message" => $message
        ];

        $request = new Request($method, $URL_LINK . '/' . $endpoint, $headers, json_encode($body));

        try {
            $response = $client->send($request);
            $responseBody = $response->getBody()->getContents();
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

    public function whatsappSenderManagement($endpoint, $method, $groupID, $message)
    {

        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $message_send = "*Message Alert!*\n\nCould not found result on Whatsapp for: *$groupID*\nPlease Send this message manually\n*<<<<Start Message>>>>*\n$message\n<<<<End Message>>>>\nBest regards: Egensolve Whatsapp Service";


        $body = [
            "groupName" => system_details()->group_id,
            "message" => $message_send
        ];

        $request = new Request($method, $URL_LINK . '/' . $endpoint, $headers, json_encode($body));

        try {
            $response = $client->send($request);
            $responseBody = $response->getBody()->getContents();
            // return $responseBody;
            return true;
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // Handle request exception, e.g., log the error or return an error response
            return false;
            // return 'Request Exception: ' . $e->getMessage();
        }
    }

    # --------------------uploadFiles------------------
    public function uploadFile($file, $path)
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs($path, $fileName, 'public');
        return $path . '/' . $fileName;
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
