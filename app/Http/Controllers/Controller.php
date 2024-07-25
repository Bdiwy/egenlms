<?php

namespace App\Http\Controllers;

use App\Models\CourseChange;
use App\Models\DefaultMemberCourse;
use App\Models\Dropdowncourse;
use DateTimeZone;
use Carbon\Carbon;
use Exception;
use FilesystemIterator;
use GuzzleHttp\Client;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\FamilyMembers;
use App\Models\fmcToken;
use Carbon\CarbonPeriod;
use GuzzleHttp\Exception\RequestException;
use Nette\Utils\DateTime;
use App\Mail\InvoiceEmail;
use App\Mail\Devoloper;
use App\Mail\ConfirmedPaid;
use App\Mail\ClassReminder;
use App\Models\Stopstudent;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
use App\Models\Payment_mode;
use GuzzleHttp\Psr7\Request;
use App\Models\GroupSessions;
use App\Mail\SalaryTeacher;
use App\Mail\ManagementEmail;
use App\Mail\ClassSession;
use App\Jobs\SendWhatsAppMessage;
use App\Mail\ClassUpdatesStudents;
use App\Mail\CourseUpdatesStudents;
use App\Mail\FamilyStatus;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Bus\DispatchesJobs;
use GGInnovative\Larafirebase\Facades\Larafirebase;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use UnexpectedValueException;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    static public function getReturningStundents($from_date = null, $to_date = null)
    {
        if (is_null($from_date) && is_null($to_date)) {
            $from_date = Carbon::parse(now(system_tz()))->format('Y-m-d');
            $to_date = Carbon::parse(now(system_tz()))->addDays(7)->format('Y-m-d');
            $returning = Stopstudent::orderBy('returned_at')
                ->where('status', '1');
        } else {
            $returning = Stopstudent::whereBetween('returned_at', [$from_date, $to_date])
                ->orderBy('returned_at')
                ->where('status', '1');
        }


        return $returning;
    }

    public function sendNotification($title, $body, $deviceTokens, $data = [], $priority = "default")
    {
        foreach ($deviceTokens as $token) {
            try {
                Larafirebase::withTitle($title)
                    ->withBody($body)
                    ->withAdditionalData($data)
                    // ->withPriority($priority)
                    ->withToken($token) // You can use also withTopic
                    ->sendNotification();
            } catch (Exception $e) {
                return $e;
            }
        }
        return true;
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
                        return "404"."\n\n" . system_details()->company_name . " Support team";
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

    public function sendInvoiceNotificationByAllMethods($parent_id, $invoice_id, $type = null, $paymentType = null, $system_notify = "invoice")
    {
        $parent = Student::find($parent_id);

        $invoice = Invoice::with('manual_invoices')->find($invoice_id);

        $sendToGroup = $parent->group_id;
        $sendToPhone = $parent->phone;
        $currency = $parent->currency;

        $parentName = $parent->first_name . ' ' . $parent->last_name;
        $parentName_ar = $parent->first_name_ar . ' ' . $parent->l_name_ar;
        $total_discount = $invoice->price * $invoice->discount;
        $total_fees = $invoice->price * (1 - $invoice->discount) * $invoice->fees;
        $total_adds = $invoice->additional;
        $total_price = $invoice->price;
        $total_custom = 0;
        if ($invoice->manual_invoices) {
            foreach ($invoice->manual_invoices as $custom_invoice) {
                $total_fees += $custom_invoice->price * (1 - $custom_invoice->discount) * $custom_invoice->fees;
                $total_adds += $custom_invoice->additional;
                $total_discount += $custom_invoice->price * $custom_invoice->discount;
                $total_price += $custom_invoice->price;
                $total_custom += $custom_invoice->price * (1 - $custom_invoice->discount) * (1 + $custom_invoice->fees) + $custom_invoice->additional;
            }
        }
        if ($parent->lang == '1') {
            $feesR = !is_null($total_fees) ? "*Fees:* $total_fees $currency\n" : "";
            $additional = !is_null($total_adds) ? "*Additional Fees:* $total_adds $currency\n" : "";
            $discount = !is_null($total_adds) ? "*Discount:* $total_discount $currency\n" : "";
        } elseif ($parent->lang == '2') {
            $feesR = !is_null($total_fees) ? "*الرسوم:* $total_fees $currency\n" : "";
            $additional = !is_null($total_adds) ? "*الرسوم الإضافية:* $total_adds $currency\n" : "";
            $discount = !is_null($total_discount) ? "*الخصم:* $total_discount $currency\n" : "";
        } elseif ($parent->lang == '3') {
            $feesR = !is_null($total_fees) ? "*Frais:* $total_fees $currency\n" : "";
            $additional = !is_null($total_adds) ? "*Frais supplémentaires:* $total_adds $currency\n" : "";
            $discount = !is_null($total_discount) ? "*Remise:* $total_discount $currency\n" : "";
        }

        if ($parent->lang == '1') {
            if (is_null($type)) {
                $header = "Payment Request";
            } else {
                $header = "Payment Reminder";
            }
        } elseif ($parent->lang == '2') {
            if (is_null($type)) {
                $header = "طلب دفع";
            } else {
                $header = "تذكير بالدفع";
            }
        } elseif ($parent->lang == '3') {
            if (is_null($type)) {
                $header = "Demande de paiement";
            } else {
                $header = "Rappel de paiement";
            }
        }

        //        return $paymentType;
        switch ($paymentType) {
            case 1:  // paypal
                $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
                break;
            case 2: // stripe
                $payment_route = route('student.pay_strip_invoices', base64_encode($invoice->serial));
                break;
            case 3: // custom
                $payment_route = route('student.pay_custom', base64_encode($invoice->serial));
                break;
            case null: //check parent payment method (1 => paypal | 2 => stripe)
                if ($parent->payment_mode->payment_method == '1') {
                    $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
                } else if ($parent->payment_mode->payment_method == '2') {
                    $payment_route = route('student.pay_strip_invoices', base64_encode($invoice->serial));
                } else if ($parent->payment_mode->payment_method == '3') {
                    $payment_route = route('student.pay_custom', base64_encode($invoice->serial));
                } else {
                    $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
                }
                break;
            default:
                $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
        }
        $payment_method_details = Payment_mode::select('key1', 'payment_method')->find($parent->payment_method);
        if ($parent->lang == '1') {
            $message =
                "*$header*\n\nAssalam Aliakum *$parentName*!\n\n*Billing Details:*\n\n*Net Price:* $total_price $currency\n"
                . "$feesR" . "$additional" . "$discount" . "*Total:* " . ($total_custom + $invoice->price * (1 - $invoice->discount)
                    * (1 + $invoice->fees) + $invoice->additional) . " $currency\n*Due Date:* " .
                date('jS F,Y', strtotime($invoice->due_date)) . ($payment_method_details->payment_method != '3' ?
                    "\n\nKindly pay your invoice by clicking on the link below.\n\n" . $payment_route : $payment_method_details->key1)
                . "\n\n" . system_details()->company_name . " Support team";
        } elseif ($parent->lang == '2') {
            $message =
                "*$header*\n\nأهلاً وسهلاً *$parentName_ar*!\n\n*تفاصيل الفواتير:*\n\n*السعر الصافي:* $total_price $currency\n" .
                "$feesR" . "$additional" . "$discount" . "*الإجمالي:* " . ($total_custom + $invoice->price * (1 - $invoice->discount)
                    * (1 + $invoice->fees) + $invoice->additional) . " $currency\n*تاريخ الاستحقاق:* " .
                date('jS F,Y', strtotime($invoice->due_date)) . ($payment_method_details->payment_method != '3' ?
                    "\n\nيرجى دفع الفاتورة الخاصة بك عن طريق النقر على الرابط أدناه.\n\n" . $payment_route : $payment_method_details->key1)
                . "\n\n" . system_details()->company_name . " فريق الدعم";
        } elseif ($parent->lang == '3') {
            $message =
                "*$header*\n\nBonjour *$parentName*!\n\n*Détails de la facturation:*\n\n*Prix net:* $total_price $currency\n" .
                "$feesR" . "$additional" . "$discount" . "*Total:* " . ($total_custom + $invoice->price * (1 - $invoice->discount)
                    * (1 + $invoice->fees) + $invoice->additional) . " $currency\n*Date d'échéance:* " .
                date('jS F,Y', strtotime($invoice->due_date)) . ($payment_method_details->payment_method != '3' ?
                    "\n\nVeuillez payer votre facture en cliquant sur le lien ci-dessous.\n\n" . $payment_route : $payment_method_details->key1)
                . "\n\n" . system_details()->company_name . " équipe de support";
        }
        $email = $parent->email;
        if ($parent->lang == '1') {
            $emailData = [
                "lang" => $parent->lang,
                "title" => is_null($type) ? 'Invoice Payment Request' : 'Payment Reminder',
                "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
                "parent_name" => $parent->first_name . ' ' . $parent->last_name,
                "persinta" => $total_fees,
                "price" => $total_price . " " . $currency,
                "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
                "additional" => !is_null($total_adds) ? "$total_adds $currency\n" : "",
                "total" => ($total_custom + $invoice->price * (1 - $invoice->discount)
                        * (1 + $invoice->fees) + $invoice->additional) . " " . $currency,
                "dueDate" => date('jS F, Y', strtotime($invoice->due_date))
            ];
        } elseif ($parent->lang == '2') {
            $emailData = [
                "lang" => $parent->lang,
                "title" => is_null($type) ? 'طلب دفع الفاتورة' : 'تذكير بالدفع',
                "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
                "parent_name" => $parent->first_name_ar . ' ' . $parent->l_name_ar,
                "persinta" => $total_fees,
                "price" => $total_price . " " . $currency,
                "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
                "additional" => !is_null($total_adds) ? "$total_adds $currency\n" : "",
                "total" => ($total_custom + $invoice->price * (1 - $invoice->discount)
                        * (1 + $invoice->fees) + $invoice->additional) . " " . $currency,
                "dueDate" => date('jS F, Y', strtotime($invoice->due_date))
            ];
        } elseif ($parent->lang == '3') {
            $emailData = [
                "lang" => $parent->lang,
                "title" => is_null($type) ? 'Demande de paiement de la facture' : 'Rappel de paiement',
                "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
                "parent_name" => $parent->first_name . ' ' . $parent->last_name,
                "persinta" => $total_fees,
                "price" => $total_price . " " . $currency,
                "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
                "additional" => !is_null($total_adds) ? "$total_adds $currency\n" : "",
                "total" => ($total_custom + $invoice->price * (1 - $invoice->discount)
                        * (1 + $invoice->fees) + $invoice->additional) . " " . $currency,
                "dueDate" => date('jS F, Y', strtotime($invoice->due_date))
            ];
        }
        $invoicey = SystemNotify::select($system_notify, 'appnotifiy')->first();
        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $parent->id], ['user_type', '1']])->first();
            if (!is_null($fcmToken)) {
                $this->sendNotification("Invoice", "Unpaid Invoice", json_decode($fcmToken->token), ["screen" => "invoices", "id" => "$invoice->id"], priority: "high");
            }

            UserNotifay::create([
                "user_id" => $parent->id,
                "user_type" => 1,
                "type" => 1,
                "seen" => "0",
                "text" => route('student.pay_invoices', base64_encode($invoice->serial)),
            ]);
        }

        if ($invoicey[$system_notify] == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                'user_id',
                $parent->id
            ]])->get();
            foreach ($settingsOFUser as $userSetting) {
                if ($system_notify == "invoice") {
                    if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value == '1') {
                        // parent want invoice to whatsapp
                        $this->whatsappSender([$sendToGroup, $sendToPhone], "$message", "low");
                    }

                    if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                        // parent want invoice to email
                        Mail::to($email)->queue(new InvoiceEmail($emailData));
                    }
                } else {
                    if ($userSetting->key == 'invoice_reminders_by_whatsapp' && $userSetting->value == '1') {
                        // parent want invoice to whatsapp
                        $this->whatsappSender([$sendToGroup, $sendToPhone], "$message", "low");
                    }

                    if ($userSetting->key == 'invoice_reminders_by_email' && $userSetting->value == '1') {
                        // parent want invoice to email
                        Mail::to($email)->queue(new InvoiceEmail($emailData));
                    }
                }
            }
        } elseif ($invoicey[$system_notify] == '2') {
            // system chat
        } elseif ($invoicey[$system_notify] == '3') {
            // whatsapp
            $this->whatsappSender([$sendToGroup, $sendToPhone], "$message");
        } elseif ($invoicey[$system_notify] == '4') {
            // email
            Mail::to($email)->queue(new InvoiceEmail($emailData));
        }
    }

    public function whatsappSender($groupID, $message, $priority = 'low', $mustPrivate = false, $mustGroup = false, $mustManagementGroup = false)
    {
        try {
            if ($mustManagementGroup) {
                $sendTo = "send-group-message";
                $groupID = system_details()->group_id;
            } else {
                if ($mustPrivate) {
                    $sendTo = "send-message";
                } else if ($mustGroup) {
                    $sendTo = "send-group-message";
                    $groupID = $groupID[0];
                } else {
                    $isGroup = system_details()->send_group;

                    if ($isGroup == 1) {
                        $sendTo = "send-group-message";
                        $groupID = $groupID[0];
                    } else {
                        $sendTo = "send-message";
                        $groupID = $groupID[1] . "@c.us";
                    }
                }
            }
            dispatch(new SendWhatsAppMessage($groupID, $message, $sendTo, "POST"))->onQueue($priority);
            return true; // Job dispatch succeeded
        } catch (Exception $e) {
            // Log or handle the exception if needed
            return false; // Job dispatch failed
        }
    }

    public function isWhatsappAvailable()
    {
        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();

        $request = new Request("GET", $URL_LINK . '/is-authenticated', [], json_encode([]));

        try {
            $response = $client->send($request);
            if (!str_contains($response->getBody()->getContents(), 'false')) {
                return true;
            } else {
                return false;
            }
        } catch (Exception) {
            return false;
        }
    }

    public function getGroupId($groupName, $parentPhone)
    {
        $URL_LINK = env('WHATSAPP_SERVER_URL');
        $client = new Client();

        $body = [
            "groupName" => $groupName,
            "parentPhone" => $parentPhone . "@c.us"
        ];
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $request = new Request("POST", $URL_LINK . '/get-group-id', $headers, json_encode($body));

        try {
            $response = $client->send($request);
            $returned = json_decode($response->getBody()->getContents());
            if ($returned->status == 404) {
                return null;
            } else {
                return $returned->group_id;
            }
        } catch (RequestException $e) {
            return null;
        }
    }

    public function sendClassReminderByAllMethods($session_id, $type = 1, $reciever = 0)
    {
        // type [1 => pending, 11 => make-up 3 => send-schedual 4 => delay 3m ]

        $session = MemberCourseDetails::with('teacher', 'parent', 'student', 'course_material')->find($session_id);
        if ($session->type == 3) {
            $group_sessions = $session->groupSessions;
            foreach ($group_sessions as $group_session) {
                $studentName = $group_session->student->name;
                $studentName_ar = $group_session->student->name_ar;
                $studentTime = date('h:i A', strtotime($group_session->student_time));
                $teacherName = $session->teacher->first_name . " " . $session->teacher->last_name;
                $teacherName_ar = $session->teacher->first_name_ar . " " . $session->teacher->l_name_ar;
                $teacherTime = date('h:i A', strtotime($session->teacher_time));
                $teacher_id = $session->teacher_id;
                $parent_id = $group_session->parent->id;
                $sendToGroup = $reciever == 0 ? $group_session->parent->group_id : $session->teacher->group_id;
                $sendToPhone = $reciever == 0 ? $group_session->parent->phone : $session->teacher->phone;
                $parentName = $group_session->parent->first_name . ' ' . $group_session->parent->last_name;
                $parentName_ar = $group_session->parent->first_name_ar . ' ' . $group_session->parent->l_name_ar;
                $email = $reciever == 0 ? $group_session->parent->email : $session->teacher->email;
                $language = $reciever == 0 ? $session->parent->lang : $session->teacher->lang;
                if ($type == 1) {
                    if ($language == '1') {
                        $appNotification = "You have class in 2 hours";
                        $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has a session in *2 Hours* at: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName_ar . "*\n\n*Please be on time*\n\n*" : "you") . system_details()->company_name . " Support team*";
                    } elseif ($language == '2') {
                        $appNotification = "لديك درس في غضون 2 ساعات";
                        $message = "السلام عليكم \n*تذكير بالدرس*\n\nالطالب: *" . $studentName_ar . "* لديه جلسة في *2 ساعات* الساعة: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* مع " . ($reciever == 0 ? "المدرس: *" . $teacherName_ar . "*\n\n*يرجى الحضور في الوقت المحدد*\n\n*" : "أنت") . " فريق دعم " . system_details()->company_name . "*";
                    } elseif ($language == '3') {
                        $appNotification = "Vous avez un cours dans 2 heures";
                        $message = "Asalam Alaikum \n*Rappel de cours*\n\nÉlève: *" . $studentName . "* a une séance dans *2 heures* à: *" . ($reciever == 0 ? date('H:i', strtotime($studentTime)) : date('H:i', strtotime($teacherTime))) . "* avec " . ($reciever == 0 ? "le professeur: *" . $teacherName . "*\n\n*Veuillez être à l'heure*\n\n*" : "vous") . " Équipe de support de " . system_details()->company_name . "*";
                    }
                } elseif ($type == 11) {
                    if ($language == '1') {
                        $appNotification = $studentName . " has a MAKE-UP session at: *" . $reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime)) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName : " you");
                        $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has a *MAKE-UP* session at: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName . "*\n\n*Please be on time*\n\n*" : "you") . system_details()->company_name . " Support team*";
                    } elseif ($language == '2') {
                        // App Notification
                        $appNotification = $studentName_ar . " لديه جلسة تعويضية في: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* مع " . ($reciever == 0 ? "المدرس: *" . $teacherName_ar : "أنت");
                        $message = "أسلام عليكم \n*تذكير بالصف*\n\nالطالب: *" . $studentName_ar . "* لديه جلسة تعويضية في: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* مع " . ($reciever == 0 ? "المدرس: *" . $teacherName_ar . "*\n\n*الرجاء التأكد من الحضور في الوقت المحدد*\n\n*" : "أنت") . system_details()->company_name . " فريق الدعم*";
                    } elseif ($language == '3') {
                        // App Notification
                        $appNotification = $studentName . " a une session de RATTRAPAGE à: *" . ($reciever == 0 ? date('H:i', strtotime($studentTime)) : date('H:i', strtotime($teacherTime))) . "* avec " . ($reciever == 0 ? "le professeur: *" . $teacherName : "vous");
                        $message = "Bonjour \n*Rappel de classe*\n\nÉlève: *" . $studentName . "* a une session de *RATTRAPAGE* à: *" . ($reciever == 0 ? date('H:i', strtotime($studentTime)) : date('H:i', strtotime($teacherTime))) . "* avec " . ($reciever == 0 ? "le professeur: *" . $teacherName . "*\n\n*Veuillez être à l'heure*\n\n*" : "vous") . system_details()->company_name . " équipe de support*";
                    }
                }
                // elseif ($type == 3) {
                //     $appNotification = $teacherName . " has a MAKE-UP session at: *" . $reciever == 1 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime)) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName : " you");
                //     $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $teacherName . "* has a *MAKE-UP* session at: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName . "*\n\n*Please be on time*\n\n*" : "you") . system_details()->company_name . " Support team*";
                // }
                // elseif ($type == 4) {
                //     $appNotification = $teacherName . " has a MAKE-UP session at: *" . $reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime)) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName : " you");
                //     $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $teacherName . "* has a *MAKE-UP* session at: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName . "*\n\n*Please be on time*\n\n*" : "you") . system_details()->company_name . " Support team*";
                // }
                if ($language == '1') {
                    $emailData = [
                        "lang" => $language,
                        "parentName" => $parentName,
                        "studentName" => $studentName,
                        "coursename" => $session->course_material->name,
                        "date" => $group_session->student_date,
                        "time" => $studentTime,
                        "teacherName" => $teacherName,
                    ];
                } elseif ($language == '2') {
                    $emailData = [
                        "lang" => $language,
                        "parentName" => $parentName_ar,
                        "studentName" => $studentName_ar,
                        "coursename" => $session->course_material->name_ar,
                        "date" => $group_session->student_date,
                        "time" => $studentTime,
                        "teacherName" => $teacherName_ar,
                    ];
                } elseif ($language == '3') {
                    $emailData = [
                        "lang" => $language,
                        "parentName" => $parentName,
                        "studentName" => $studentName,
                        "coursename" => $session->course_material->name,
                        "date" => $group_session->student_date,
                        "time" => $studentTime,
                        "teacherName" => $teacherName,
                    ];
                }


                $invoicey = SystemNotify::select('classreminder', 'appnotifiy')->first();
                if ($invoicey->appnotifiy == '1') {
                    // is push notification
                    # 1=>student {||} 2=>teacher
                    $fcmToken = fmcToken::select('token')->where([['user_id', $parent_id], ['user_type', $reciever == 0 ? '1' : '2']])->first();
                    if (!is_null($fcmToken)) {
                        $this->sendNotification(
                            "Class reminder",
                            $appNotification,
                            json_decode($fcmToken->token),
                            ["screen" => "home"]
                        );
                    }
                    UserNotifay::create([
                        "user_id" => $parent_id,
                        "user_type" => $reciever == 0 ? 1 : 2,
                        "type" => 2,
                        "seen" => "0",
                        "text" => $appNotification,
                    ]);
                }

                if ($invoicey->classreminder == '1') {
                    // as user profile
                    $settingsOFUser = UserSetting::where([['user_type', $reciever == 0 ? 'App\Models\Student' : 'App\Models\Teacher'], [
                        'user_id',
                        $reciever == 0 ? $parent_id : $teacher_id
                    ]])->get();
                    foreach ($settingsOFUser as $userSetting) {
                        if ($userSetting->key == 'class_reminders_by_whatsapp' && $userSetting->value == '1') {
                            // user want invoice to whatsapp
                            $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$message");
                        }

                        if ($userSetting->key == 'class_reminders_by_email' && $userSetting->value == '1') {
                            // user want invoice to email
                            Mail::to($email)->queue(new ClassReminder($emailData));
                            return true;
                        }
                    }
                } elseif ($invoicey->classreminder == '2') {
                    // system chat
                } elseif ($invoicey->classreminder == '3') {
                    // whatsapp
                    $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$message");
                } elseif ($invoicey->classreminder == '4') {
                    // email
                    Mail::to($email)->queue(new ClassReminder($emailData));
                    return true;
                }
            }
        } else {

            $studentName = $session->student->name;
            $studentName_ar = $session->student->name_ar;
            $studentTime = date('h:i A', strtotime($session->student_time));
            $teacherName = $session->teacher->first_name . " " . $session->teacher->last_name;
            $teacherName_ar = $session->teacher->first_name_ar . " " . $session->teacher->l_name_ar;

            $teacherTime = date('h:i A', strtotime($session->teacher_time));
            $teacher_id = $session->teacher_id;
            $parent_id = $session->parent->id;
            $sendToGroup = $reciever == 0 ? $session->parent->group_id : $session->teacher->group_id;
            $sendToPhone = $reciever == 0 ? $session->parent->phone : $session->teacher->phone;
            $parentName = $session->parent->first_name . ' ' . $session->parent->last_name;
            $parentName_ar = $session->parent->first_name_ar . ' ' . $session->parent->l_name_ar;
            $email = $reciever == 0 ? $session->parent->email : $session->teacher->email;
            $language = $reciever == 0 ? $session->parent->lang : $session->teacher->lang;
            if ($type == 1) {
                if ($language == '1') {
                    $appNotification = "You have class in 2 hours";
                    $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has a session in *2 Hours* at: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName . "*\n\n*Please be on time*\n\n*" : "you") . system_details()->company_name . " Support team*";
                } elseif ($language == '2') {
                    // Arabic Message
                    $appNotification = "لديك حصة بعد ساعتين";
                    $message = "السلام عليكم\n*تذكير بالحصة*\n\nالطالب: *" . $studentName_ar . "* لديه حصة بعد *ساعتين* في الساعة: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* مع " . ($reciever == 0 ? "المعلم: *" . $teacherName_ar . "*\n\n*يرجى الحضور في الوقت المحدد*\n\n*" : "أنت") . system_details()->company_name . " Support team*";
                } elseif ($language == '3') {
                    // French Message
                    $appNotification = "Vous avez cours dans 2 heures";
                    $message = "Asalam Alaikum\n*Rappel de cours*\n\nÉlève: *" . $studentName . "* a une session dans *2 heures* à: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* avec " . ($reciever == 0 ? "l'enseignant: *" . $teacherName . "*\n\n*Veuillez être à l'heure*\n\n*" : "vous") . system_details()->company_name . " Support team*";
                }
            } elseif ($type == 11) {
                if ($language == '1') {
                    $appNotification = $studentName . " has a MAKE-UP session at: *" . $reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime)) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName : " you");
                    $message = "Asalam Alaikum \n*Class reminder*\n\nStudent: *" . $studentName . "* has a *MAKE-UP* session at: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* with " . ($reciever == 0 ? "teacher: *" . $teacherName . "*\n\n*Please be on time*\n\n*" : "you") . system_details()->company_name . " Support team*";
                } elseif ($language == '2') {
                    // App Notification
                    $appNotification = $studentName_ar . " لديه جلسة تعويضية في: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* مع " . ($reciever == 0 ? "المدرس: *" . $teacherName_ar : "أنت");
                    $message = "السلام عليكم \n*تذكير بالحصة*\n\nالطالب: *" . $studentName_ar . "* لديه *حصة تعويضية* في: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* مع " . ($reciever == 0 ? "المدرس: *" . $teacherName_ar . "*\n\n*يرجى الحضور في الوقت المحدد*\n\n*" : "أنت") . system_details()->company_name . " فريق الدعم*";
                } elseif ($language == '3') {
                    $appNotification = $studentName . " a une session de RATTRAPAGE à: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* avec " . ($reciever == 0 ? "le professeur: *" . $teacherName : " vous");
                    $message = "Bonjour \n*Rappel de cours*\n\nL'étudiant: *" . $studentName . "* a une session de *RATTRAPAGE* à: *" . ($reciever == 0 ? date('h:i A', strtotime($studentTime)) : date('h:i A', strtotime($teacherTime))) . "* avec " . ($reciever == 0 ? "le professeur: *" . $teacherName . "*\n\n*Veuillez être à l'heure*\n\n*" : "vous") . " Équipe de soutien de " . system_details()->company_name . "*";
                }
            }

            if ($language == '1') {
                $emailData = [
                    "lang" => $language,
                    "parentName" => $parentName,
                    "studentName" => $studentName,
                    "coursename" => $session->course_material->name,
                    "date" => $session->student_date,
                    "time" => $studentTime,
                    "teacherName" => $teacherName,
                ];
            } elseif ($language == '2') {
                $emailData = [
                    "lang" => $language,
                    "parentName" => $parentName_ar,
                    "studentName" => $studentName_ar,
                    "coursename" => $session->course_material->name_ar,
                    "date" => $session->student_date,
                    "time" => $studentTime,
                    "teacherName" => $teacherName_ar,
                ];
            } elseif ($language == '3') {
                $emailData = [
                    "lang" => $language,
                    "parentName" => $parentName,
                    "studentName" => $studentName,
                    "coursename" => $session->course_material->name,
                    "date" => $session->student_date,
                    "time" => $studentTime,
                    "teacherName" => $teacherName,
                ];
            }
            $invoicey = SystemNotify::select('classreminder', 'appnotifiy')->first();
            if ($invoicey->appnotifiy == '1') {
                // is push notification
                # 1=>student {||} 2=>teacher
                $fcmToken = fmcToken::select('token')->where([['user_id', $parent_id], ['user_type', $reciever == 0 ? '1' : '2']])->first();
                if (!is_null($fcmToken)) {
                    $this->sendNotification(
                        "Class reminder",
                        $appNotification,
                        json_decode($fcmToken->token),
                        ["screen" => "home"]
                    );
                }
                UserNotifay::create([
                    "user_id" => $parent_id,
                    "user_type" => $reciever == 0 ? 1 : 2,
                    "type" => 2,
                    "seen" => "0",
                    "text" => $appNotification,
                ]);
            }

            if ($invoicey->classreminder == '1') {
                // as user profile
                $settingsOFUser = UserSetting::where([['user_type', $reciever == 0 ? 'App\Models\Student' : 'App\Models\Teacher'], [
                    'user_id',
                    $reciever == 0 ? $parent_id : $teacher_id
                ]])->get();
                foreach ($settingsOFUser as $userSetting) {
                    if ($userSetting->key == 'class_reminders_by_whatsapp' && $userSetting->value == '1') {
                        // user want invoice to whatsapp
                        $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$message");
                    }

                    if ($userSetting->key == 'class_reminders_by_email' && $userSetting->value == '1') {
                        // user want invoice to email
                        // dd($email);
                        Mail::to($email)->queue(new ClassReminder($emailData));
                        return true;
                    }
                }
            } elseif ($invoicey->classreminder == '2') {
                // system chat
            } elseif ($invoicey->classreminder == '3') {
                // whatsapp
                $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$message");
            } elseif ($invoicey->classreminder == '4') {
                // email
                Mail::to($email)->queue(new ClassReminder($emailData));
                return true;
            }
        }
    }

    public function sendClassUpdateByAllMethods($session_id, $type, $newData = null, $newTime = null, $customMessage = null, $reciever = 0, $attendance = [], $new_teacher_id = null, $new_duration = null, $old_time = null)
    {
        // $type must in [1=>waiting, 2=>running, 3=>cancel, 4=>absent, 5=>end class]
        // $reciever [0=>student, 1=>teacher]
        $setting=Setting::select('whatsapp')->first();
        $session = MemberCourseDetails::with('teacher', 'parent', 'student', 'course_material')->find($session_id);
        if ($session->type == 3) {
            if (count($attendance) > 0) {
                $group_sessions = $session->groupSessions()->whereIn('student_id', $attendance)->get();
            } else {
                $group_sessions = $session->groupSessions()->get();
            }

            foreach ($group_sessions as $group_session) {
                $studentName = $group_session->student->name;
                $studentName_ar = $group_session->student->name_ar;
                $studentTime = date('h:i A', strtotime($group_session->student_time));
                $teacher_id = $session->teacher_id;
                $teacherName = $session->teacher->first_name . " " . $session->teacher->last_name;
                $teacherName_ar = $session->teacher->first_name_ar . " " . $session->teacher->l_name_ar;
                $teacherTime = date('h:i A', strtotime($session->teacher_time));
                $parent_id = $group_session->parent->id;
                $sendToPhoneManagement =$setting->whatsapp;
                $managementsendmassage =0;
                $sendToGroupManagement = $setting->group_id;
                $sendToGroup = $reciever == 0 ? $group_session->parent->group_id : $session->teacher->group_id;
                $sendToPhone = $reciever == 0 ? $group_session->parent->phone : $session->teacher->phone;
                $parentName = $group_session->parent->first_name . ' ' . $group_session->parent->last_name;
                $email = $reciever == 0 ? $group_session->parent->email : $session->teacher->email;
                $parentName_ar = $group_session->parent->first_name_ar . ' ' . $group_session->parent->l_name_ar;
                $language = $reciever == 0 ? $group_session->parent->lang : $session->teacher->lang;
                if ($session->files) {
                    $domain = route('student.attachement', base64_encode($session->id));
                }
                if (is_null($customMessage)) {
                    if ($type == "1") {
                        // waiting
                        if ($language == '1') {
                            $AppMessage = "Hurry up, " . ($reciever == 0 ? "Teacher" : "Student") . ($reciever == 0 ? $teacherName : $studentName) . " is waiting for you in class room "; # waiting
                            $whatsappMessage = ($reciever == 0 ? "Assalam Alaikum\n" : null) . "*Class reminder*\n\n" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " *is waiting for " . ($reciever == 0 ? $studentName : "you") . "* in class room Please hurry and join the class\n\n" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "\n\n*" . system_details()->company_name . " Support team*";
                            $emailMessage = ($reciever == 0 ? "Assalam Alaikum<br>" : null) . "*Class reminder*<br><br>" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " *is waiting for " . ($reciever == 0 ? $studentName : "you") . "* in class room Please hurry and join the class<br><br>" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "<br><br>*" . system_details()->company_name . "* Support team";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $AppMessage = "هيا " . ($reciever == 0 ? "المعلم" : "الطالب") . ($reciever == 0 ? $teacherName_ar : $studentName_ar) . " في انتظارك في غرفة الصف";
                            $whatsappMessage = ($reciever == 0 ? "السلام عليكم\n" : null) . "*تذكير بالصف*\n\n" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " *ينتظر " . ($reciever == 0 ? $studentName_ar : "أنت") . "* في غرفة الصف. يرجى الإسراع والانضمام إلى الصف\n\n" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "\n\n*" . system_details()->company_name . " فريق الدعم*";
                            $emailMessage = ($reciever == 0 ? "السلام عليكم<br>" : null) . "*تذكير بالصف*<br><br>" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " *ينتظر " . ($reciever == 0 ? $studentName_ar : "أنت") . "* في غرفة الصف. يرجى الإسراع والانضمام إلى الصف<br><br>" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "<br><br>*" . system_details()->company_name . " فريق الدعم*";
                        } elseif ($language == '3') {
                            // French Messages
                            $AppMessage = "Dépêchez-vous, " . ($reciever == 0 ? "le professeur" : "l'étudiant") . ($reciever == 0 ? $teacherName : $studentName) . " vous attend dans la salle de classe";
                            $whatsappMessage = ($reciever == 0 ? "Assalam Alaikum\n" : null) . "*Rappel de cours*\n\n" . ($reciever == 0 ? "Le professeur " . $teacherName : "L'étudiant " . $studentName) . " *attend " . ($reciever == 0 ? $studentName : "vous") . "* dans la salle de classe. Veuillez vous dépêcher et rejoindre le cours\n\n" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "\n\n*" . system_details()->company_name . " Équipe de support*";
                            $emailMessage = ($reciever == 0 ? "Assalam Alaikum<br>" : null) . "*Rappel de cours*<br><br>" . ($reciever == 0 ? "Le professeur " . $teacherName : "L'étudiant " . $studentName) . " *attend " . ($reciever == 0 ? $studentName : "vous") . "* dans la salle de classe. Veuillez vous dépêcher et rejoindre le cours<br><br>" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "<br><br>*" . system_details()->company_name . " Équipe de support*";
                        }
                    } elseif ($type == "3") {
                        // canceled class / cancel request approved
                        if ($language == '1') {
                            $AppMessage = "Session with " . ($reciever == 0 ? "teacher " . $teacherName : "student " . $studentName) . " has been canceled and rescheduled"; # cancel
                            $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* is marked as canceled, it will be rescheduled at *$newData " . date('h:i A', strtotime($newTime)) . "* Please be on time" . ($reciever == 0 ? "\n\njazakallah khayrn" : null) . "\n\n*" . system_details()->company_name . " Support team*";
                            $emailMessage = "DETAILS OF LESSON<br>The session of <b>$studentName</b> at <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> is marked as canceled, it will be rescheduled at $newData " . date('h:i A', strtotime($newTime)) . " Please be on time" . ($reciever == 0 ? "<br>jazakallah khayrn" : null) . "<br><br><b>" . system_details()->company_name . "</b> Support team";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $AppMessage = "تم إلغاء الحصة  مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " وتمت إعادة جدولتها";
                            $whatsappMessage = "*تفاصيل الدرس*\n\nجلسة *$studentName_ar* في *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* تم إلغاؤها، وستتم إعادة جدولتها في *$newData " . date('h:i A', strtotime($newTime)) . "*. يرجى أن تكون في الوقت المحدد" . ($reciever == 0 ? "\n\nجزاك الله خيرًا" : null) . "\n\n*" . system_details()->company_name . " فريق الدعم*";
                            $emailMessage = "تفاصيل الدرس<br>تم إلغاء جلسة <b>$studentName_ar</b> في <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b>، وستتم إعادة جدولتها في <b>$newData " . date('h:i A', strtotime($newTime)) . "</b>. يرجى أن تكون في الوقت المحدد" . ($reciever == 0 ? "<br>جزاك الله خيرًا" : null) . "<br><br><b>" . system_details()->company_name . "</b> فريق الدعم";
                        } elseif ($language == '3') {
                            // French Messages
                            $AppMessage = "La session avec " . ($reciever == 0 ? "le professeur " . $teacherName : "l'étudiant " . $studentName) . " a été annulée et reprogrammée";
                            $whatsappMessage = "*DÉTAILS DE LA LEÇON*\n\nLa session de *$studentName* à *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* est marquée comme annulée, elle sera reprogrammée à *$newData " . date('h:i A', strtotime($newTime)) . "*. Veuillez être à l'heure" . ($reciever == 0 ? "\n\njazakallah khayrn" : null) . "\n\n*" . system_details()->company_name . " Équipe de support*";
                            $emailMessage = "DÉTAILS DE LA LEÇON<br>La session de <b>$studentName</b> à <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> est marquée comme annulée, elle sera reprogrammée à <b>$newData " . date('h:i A', strtotime($newTime)) . "</b>. Veuillez être à l'heure" . ($reciever == 0 ? "<br>jazakallah khayrn" : null) . "<br><br><b>" . system_details()->company_name . "</b> Équipe de support";
                        }
                    } elseif ($type == "4") {
                        if ($language == '1') {
                            // student absent
                            $whatsappMessage = "*CLASS UPDATE*\n*Student: $studentName*\n\nThe teacher has Marked the class for $studentName as ABSENT; because, our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.\n\n*There will be no Make-up class or adjustment in the invoice for this class.*\n\nPLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :\n" . route('student.privacy') . "\n\n*Note:* If you believe there was a mistake, feel free to contact us.";
                            $AppMessage = "Session has been marked as absent by student " . $studentName . " from teacher " . $teacherName;
                            $emailMessage = "*CLASS UPDATE*<br>*Student : $studentName*<br><br>The teacher has Marked the class for $studentName as ABSENT; because, our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.<br><br>*There will be no Make-up class or adjustment in the invoice for this class.*<br><br>PLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :<br>" . route('student.privacy') . "<br><br>*Note:* If you believe there was a mistake, feel free to contact us.";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $whatsappMessage = "*تحديث الفصل*\n*الطالب: $studentName_ar*\n\nقام المعلم بوضع علامة غياب على الفصل للطالب $studentName_ar لأن إدارتنا في " . system_details()->company_name . " لم تتلق أي إشعار من جانبك قبل ساعة واحدة على الأقل من وقت الفصل.\n\n*لن يكون هناك فصل تعويضي أو تعديل في الفاتورة لهذا الفصل.*\n\nيرجى مراجعة السياسة لمزيد من التفاصيل حول الغيابات:\n" . route('student.privacy') . "\n\n*ملاحظة:* إذا كنت تعتقد أن هناك خطأ، فلا تتردد في الاتصال بنا.";
                            $AppMessage = "تم تحديث الحصة وضع علامة غياب على الجلسة بواسطة الطالب " . $studentName_ar . " مع المعلم " . $teacherName_ar;
                            $emailMessage = "<b>تحديث الفصل</b><br><b>الطالب: $studentName_ar</b><br><br>قام المعلم بوضع علامة غياب على الفصل للطالب $studentName لأن إدارتنا في " . system_details()->company_name . " لم تتلق أي إشعار من جانبك قبل ساعة واحدة على الأقل من وقت الفصل.<br><br><b>لن يكون هناك فصل تعويضي أو تعديل في الفاتورة لهذا الفصل.</b><br><br>يرجى مراجعة السياسة لمزيد من التفاصيل حول الغيابات:<br>" . route('student.privacy') . "<br><br><b>ملاحظة:</b> إذا كنت تعتقد أن هناك خطأ، فلا تتردد في الاتصال بنا.";
                        } elseif ($language == '3') {
                            // French Messages
                            $whatsappMessage = "*MISE À JOUR DE LA CLASSE*\n*Étudiant: $studentName*\n\nL'enseignant a marqué la classe pour $studentName comme ABSENT car nos administrateurs à " . system_details()->company_name . " n'ont reçu aucun avis de votre part au moins 1 heure avant l'heure de la classe.\n\n*Il n'y aura pas de cours de rattrapage ou d'ajustement de la facture pour cette classe.*\n\nVeuillez consulter la politique pour plus de détails sur les absences:\n" . route('student.privacy') . "\n\n*Remarque:* Si vous pensez qu'il y a eu une erreur, n'hésitez pas à nous contacter.";
                            $AppMessage = "La session a été marquée comme absente par l'étudiant " . $studentName . " de l'enseignant " . $teacherName;
                            $emailMessage = "<b>MISE À JOUR DE LA CLASSE</b><br><b>Étudiant: $studentName</b><br><br>L'enseignant a marqué la classe pour $studentName comme ABSENT car nos administrateurs à " . system_details()->company_name . " n'ont reçu aucun avis de votre part au moins 1 heure avant l'heure de la classe.<br><br><b>Il n'y aura pas de cours de rattrapage ou d'ajustement de la facture pour cette classe.</b><br><br>Veuillez consulter la politique pour plus de détails sur les absences:<br>" . route('student.privacy') . "<br><br><b>Remarque:</b> Si vous pensez qu'il y a eu une erreur, n'hésitez pas à nous contacter.";
                        }
                    } elseif ($type == "5") {
                        // teacher ended class
                        if ($language == '1') {
                            $whatsappMessage = "*DETAILS OF LESSON*\n\n the session was ended  *Student :* $studentName\n*Course: {$session->course_material->name}*" . (!is_null($session->summary) ? "\n*Lesson Summary:* $session->summary" : null) . (!is_null($session->homework) ? "\n---------------\n*Homework Details:* $session->homework" : null) . "\n\n" . (!is_null($session->files) ? "\n---------------\n*Attachement Details:* $domain" : null) . "\n\n *" . system_details()->company_name . "* Support team";
                            $AppMessage = "Class with teacher " . $teacherName . " has ended with student " . $studentName; # end class
                            $emailMessage = "Assalam Alaikum <br>DETAILS OF LESSON<br><br>Student : $studentName<br>Course: {$session->course_material->name}" . (!is_null($session->summary) ? "<br>Lesson Summary: $session->summary" : null) . (!is_null($session->homework) ? "<br>---------------<br>Homework Details: $session->homework<br>" : null) . (!is_null($session->files) ? "<br>---------------<br>Attachement Details: $domain<br>" : null) . system_details()->company_name . " Support team";
                        } elseif ($language == '2') {
                            $whatsappMessage = "*تفاصيل الدرس*\n\nتم إنهاء الجلسة *الطالب:* $studentName_ar\n*الدورة:* {$session->course_material->name_ar}" .
                                (!is_null($session->summary) ? "\n*ملخص الدرس:* $session->summary" : null) .
                                (!is_null($session->homework) ? "\n---------------\n*تفاصيل الواجب المنزلي:* $session->homework" : null) .
                                (!is_null($session->files) ? "\n---------------\n*تفاصيل المرفقات:* $domain" : null) .
                                "\n\n*" . system_details()->company_name . "* فريق الدعم";
                            $AppMessage = "انتهى الدرس مع المعلم " . $teacherName_ar . " مع الطالب " . $studentName_ar;
                            $emailMessage = "السلام عليكم <br><b>تفاصيل الدرس</b><br><br>الطالب: $studentName_ar<br>الدورة: {$session->course_material->name_ar}" .
                                (!is_null($session->summary) ? "<br>ملخص الدرس: $session->summary" : null) .
                                (!is_null($session->homework) ? "<br>---------------<br>تفاصيل الواجب المنزلي: $session->homework<br>" : null) .
                                (!is_null($session->files) ? "<br>---------------<br>تفاصيل المرفقات: $domain<br>" : null) .
                                "<br>*" . system_details()->company_name . "* فريق الدعم";
                        } elseif ($language == '3') {
                            $whatsappMessage = "*DÉTAILS DU COURS*\n\nLa session a été terminée *Étudiant:* $studentName\n*Cours:* {$session->course_material->name}" .
                                (!is_null($session->summary) ? "\n*Résumé de la leçon:* $session->summary" : null) .
                                (!is_null($session->homework) ? "\n---------------\n*Détails des devoirs:* $session->homework" : null) .
                                (!is_null($session->files) ? "\n---------------\n*Détails des pièces jointes:* $domain" : null) .
                                "\n\n*" . system_details()->company_name . "* Équipe de support";

                            $AppMessage = "Le cours avec l'enseignant " . $teacherName . " a pris fin avec l'étudiant " . $studentName;

                            $emailMessage = "Assalam Alaikum <br><b>DÉTAILS DU COURS</b><br><br>Étudiant: $studentName<br>Cours: {$session->course_material->name}" .
                                (!is_null($session->summary) ? "<br>Résumé de la leçon: $session->summary" : null) .
                                (!is_null($session->homework) ? "<br>---------------<br>Détails des devoirs: $session->homework<br>" : null) .
                                (!is_null($session->files) ? "<br>---------------<br>Détails des pièces jointes: $domain<br>" : null) .
                                "<br>*" . system_details()->company_name . "* Équipe de support";
                        }
                    } elseif ($type == "6") {
                        if ($language == '1') {
                            // teacher absent
                            $whatsappMessage = "*Assalamu Alikum...*\n\nPlease keep in mind that the class for *$studentName* was marked as absent from your side and there will be a deduction from your salary.\n\nPlease check out policy for more details:\n" . route('teacher.privacy') . "\n\nJzakom Allah khairan.\n\n*" . system_details()->company_name . "* Support team";
                            $AppMessage = "Session with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been marked as absent";
                            $emailMessage = "*Assalamu Alikum...*<br>Please keep in mind that the class for *$studentName* was marked as absent from your side and there will be a deduction from your salary.<br>Please check out policy for more details:<br>" . route('teacher.privacy') . "<br>Jzakom Allah khairan.<br>" . system_details()->company_name . " Support team";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $whatsappMessage = "*السلام عليكم...*\n\nيرجى العلم بأن الحصة الخاصة بالطالب *" . ($reciever == 0 ? "Teacher " . $teacherName_ar : "Student " . $studentName_ar) . "* قد تم تحديدها كغياب من طرفك وسيكون هناك خصم من راتبك.\n\nيرجى الاطلاع على السياسة لمزيد من التفاصيل:\n" . route('teacher.privacy') . "\n\nجزاكم الله خيرًا.\n\n*" . system_details()->company_name . "* فريق الدعم";
                            $AppMessage = "تم تحديد جلسة مع " . $studentName_ar . " كغياب";
                            $emailMessage = "*السلام عليكم...*<br>يرجى العلم بأن الحصة الخاصة بالطالب *$studentName_ar* قد تم تحديدها كغياب من طرفك وسيكون هناك خصم من راتبك.<br>يرجى الاطلاع على السياسة لمزيد من التفاصيل:<br>" . route('teacher.privacy') . "<br>جزاكم الله خيرًا.<br><br>*" . system_details()->company_name . "* فريق الدعم";
                        } elseif ($language == '3') {
                            // French Messages
                            $whatsappMessage_fr = "*Assalamu Alikum...*\n\nVeuillez noter que la classe pour *$studentName* a été marquée comme absente de votre part et qu'il y aura une déduction de votre salaire.\n\nVeuillez consulter la politique pour plus de détails:\n" . route('teacher.privacy') . "\n\nJzakom Allah khairan.\n\n*" . system_details()->company_name . "* Équipe de support";
                            $AppMessage_fr = "La session avec " . $studentName . " a été marquée comme absente";
                            $emailMessage_fr = "*Assalamu Alikum...*<br>Veuillez noter que la classe pour *$studentName* a été marquée comme absente de votre part et qu'il y aura une déduction de votre salaire.<br>Veuillez consulter la politique pour plus de détails:<br>" . route('teacher.privacy') . "<br>Jzakom Allah khairan.<br><br>*" . system_details()->company_name . "* Équipe de support";
                        }
                    } elseif ($type == "7") {
                        if ($language == '1') {
                            // teacher canceled class (auto make-up)
                            $AppMessage = "Session with " . ($reciever == 0 ? "teacher " . $teacherName : "student " . $studentName) . " has been canceled"; # cancel
                            $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* is marked as canceled it will be *made up at the end-of-course*" . ($reciever == 0 ? "\n\njazakallah khayrn" : null);
                            $emailMessage = "DETAILS OF LESSON<br>The session of <b>$studentName</b> at <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b>is marked as canceled it will be made up at the end-of-course" . ($reciever == 0 ? " Please be in time<br>jazakallah khayrn" : null);
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $AppMessage = "تم إلغاء الجلسة مع " . ($reciever == 0 ? "المعلم " . $studentName_ar : "الطالب " . $studentName_ar);
                            $whatsappMessage = "*تفاصيل الدرس*\n\nالجلسة الخاصة بـ *$studentName_ar* في *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* تم إلغاؤها، سيتم تعويضها في نهاية الدورة" . ($reciever == 0 ? "\n\nجزاكم الله خيرًا" : null);
                            $emailMessage = "تفاصيل الدرس<br>الجلسة الخاصة بـ <b>$studentName_ar</b> في <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> تم إلغاؤها، سيتم تعويضها في نهاية الدورة" . ($reciever == 0 ? " يرجى الحضور في الوقت المحدد<br>جزاكم الله خيرًا" : null);
                        } elseif ($language == '3') {
                            // French Messages
                            $AppMessage = "La session avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été annulée";
                            $whatsappMessage = "*DÉTAILS DE LA LEÇON*\n\nLa session de *$studentName* à *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* est marquée comme annulée, elle sera rattrapée à la fin du cours" . ($reciever == 0 ? "\n\njazakallah khayrn" : null);
                            $emailMessage = "DÉTAILS DE LA LEÇON<br>La session de <b>$studentName</b> à <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> est marquée comme annulée, elle sera rattrapée à la fin du cours" . ($reciever == 0 ? " Veuillez être à l'heure<br>jazakallah khayrn" : null);
                        }
                    } elseif ($type == "8") {
                        // rejected cancel request
                        if ($language == '1') {

                            $AppMessage = "Your cancel request with " . ($reciever == 0 ? "Teacher *" . $teacherName : "Student *" . $studentName) . "* has been *REJECTED*"; # cancel
                            $whatsappMessage = "Your cancel request with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been *REJECTED*. Please be on time.\n\njazakallah khayrn\n\n" . system_details()->company_name . " Support team";
                            $emailMessage = "Your cancel request with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been <b>REJECTED</b>. Please be on time.jazakallah khayrn <br><br><b>" . system_details()->company_name . "</b> Support team";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $AppMessage = "تم رفض طلب الإلغاء الخاص بك مع " . ($reciever == 0 ? "المعلم *" . $teacherName_ar : "الطالب *" . $studentName_ar) . "*";
                            $whatsappMessage = "تم رفض طلب الإلغاء الخاص بك مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . ". يرجى التواجد في الوقت المحدد.\n\nجزاكم الله خيرًا\n\n" . system_details()->company_name . " فريق الدعم";
                            $emailMessage = "تم رفض طلب الإلغاء الخاص بك مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . ". يرجى التواجد في الوقت المحدد. جزاكم الله خيرًا <br><br><b>" . system_details()->company_name . "</b> فريق الدعم";
                        } elseif ($language == '3') {
                            // French Messages
                            $AppMessage = "Votre demande d'annulation avec " . ($reciever == 0 ? "l'enseignant *" . $teacherName : "l'étudiant *" . $studentName) . "* a été *REJETÉE*";
                            $whatsappMessage = "Votre demande d'annulation avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été *REJETÉE*. Veuillez être à l'heure.\n\njazakallah khayrn\n\n" . system_details()->company_name . " Équipe de support";
                            $emailMessage = "Votre demande d'annulation avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été <b>REJETÉE</b>. Veuillez être à l'heure. jazakallah khayrn <br><br><b>" . system_details()->company_name . "</b> Équipe de support";
                        }
                    } elseif ($type == "9") {
                        // cancel request
                        if ($language == '1') {
                            $AppMessage = ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " submitted a cancel request"; # cancel
                            $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . $studentTime . "* has been requested as *CANCELED* " . (!is_null($newData) ? "at " . $newData . " " . $newTime : null) . ". You can either approve or reject this request through our mobile app.\n\njazakallah khayrn";
                            $emailMessage = "DETAILS OF LESSON<br>The session of <b>$studentName</b> at <b>" . $studentTime . "</b> has been requested as <b>CANCELED</b> at " . (!is_null($newData) ? "at " . $newData . " " . $newTime : null) . ". You can either approve or reject this request through our mobile app.<br>jazakallah khayrn";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $AppMessage = ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " قدم طلب إلغاء";
                            $whatsappMessage = "*تفاصيل الدرس*\n\nتم طلب إلغاء حصة *$studentName_ar* في الساعة *" . $studentTime . "* " . (!is_null($newData) ? "في " . $newData . " " . date('h:i A', strtotime($newTime)) : null) . ". يمكنك الموافقة أو الرفض من خلال تطبيقنا.\n\nجزاكم الله خيرًا";
                            $emailMessage = "تفاصيل الدرس<br>تم طلب إلغاء حصة <b>$studentName_ar</b> في الساعة <b>" . $studentTime . "</b> " . (!is_null($newData) ? "في " . $newData . " " . date('h:i A', strtotime($newTime)) : null) . ". يمكنك الموافقة أو الرفض من خلال تطبيقنا.<br>جزاكم الله خيرًا";
                        } elseif ($language == '3') {
                            // French Messages
                            $AppMessage = ($reciever == 0 ? "L'enseignant " . $teacherName : "L'étudiant " . $studentName) . " a soumis une demande d'annulation";
                            $whatsappMessage = "*DÉTAILS DU COURS*\n\nLa session de *$studentName* à *" . $studentTime . "* a été demandée comme *ANNULÉE* " . (!is_null($newData) ? "à " . $newData . " " . $newTime : null) . ". Vous pouvez approuver ou rejeter cette demande via notre application mobile.\n\njazakallah khayrn";
                            $emailMessage = "DÉTAILS DU COURS<br>La session de <b>$studentName</b> à <b>" . $studentTime . "</b> a été demandée comme <b>ANNULÉE</b> " . (!is_null($newData) ? "à " . $newData . " " . $newTime : null) . ". Vous pouvez approuver ou rejeter cette demande via notre application mobile.<br>jazakallah khayrn";
                        }
                    } else if ($type == "10") {
                        if ($language == '1') {
                            $AppMessage = "Class with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been updated"; # cancel
                            $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . ($reciever == 0 ? date('h:i A', strtotime($old_time)) : date('h:i A', strtotime($old_time))) . "* has been updated.\n" . "Session will be at " . (!is_null($newData) ? "*$newData* *$newTime*" : null) . " for " . $new_duration . " mins";
                            $emailMessage = "<b>DETAILS OF LESSON</b><br><br>The session of *$studentName* at *" . ($reciever == 0 ? date('h:i A', strtotime($old_time)) : date('h:i A', strtotime($old_time))) . "* has been updated.<br>" . "Session will be at " . (!is_null($newData) ? "<b>$newData</b> <b>$newTime</b>" : null) . " for " . $new_duration . " mins";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $newTime = date('h:i A', strtotime($newTime));
                            $AppMessage = "تم تحديث الحصة مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar);
                            $whatsappMessage = "*تفاصيل الدرس*\n\nتم تحديث حصة *$studentName_ar* في الساعة *" . ($reciever == 0 ? date('h:i A', strtotime($old_time)) : date('h:i A', strtotime($old_time))) . "*.\n" . "ستكون الحصة في يوم " . (!is_null($newData) ? "*$newData* " : null) . " لمدة " . $new_duration . " دقيقة.";
                            $emailMessage = "<b>تفاصيل الدرس</b><br><br>تم تحديث حصة *$studentName_ar* في الساعة *" . ($reciever == 0 ? date('h:i A', strtotime($old_time)) : date('h:i A', strtotime($old_time))) . "*.<br>" . "ستكون الحصة في " . (!is_null($newData) ? "<b>$newData</b> <b>$newTime</b>" : null) . " لمدة " . $new_duration . " دقيقة.";
                        } elseif ($language == '3') {
                            // French Messages
                            $AppMessage = "Le cours avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été mis à jour";
                            $whatsappMessage = "*DÉTAILS DU COURS*\n\nLa session de *$studentName* à *" . ($reciever == 0 ? date('h:i A', strtotime($old_time)) : date('h:i A', strtotime($old_time))) . "* a été mise à jour.\n" . "La session sera à " . (!is_null($newData) ? "*$newData* *$newTime*" : null) . " pour " . $new_duration . " minutes.";
                            $emailMessage = "<b>DÉTAILS DU COURS</b><br><br>La session de *$studentName* à *" . ($reciever == 0 ? date('h:i A', strtotime($old_time)) : date('h:i A', strtotime($old_time))) . "* a été mise à jour.<br>" . "La session sera à " . (!is_null($newData) ? "<b>$newData</b> <b>$newTime</b>" : null) . " pour " . $new_duration . " minutes.";
                        }

                        if (!is_null($new_teacher_id)) {
                            if ($language == '1') {
                                $whatsappMessage .= "\nTeacher has changed, your new teacher is *" . teacher_name($new_teacher_id) . "*";
                                $emailMessage .= "<br>Teacher has changed, your new teacher is <b>" . teacher_name($new_teacher_id) . "</b>";
                            } elseif ($language == '2') {
                                $whatsappMessage .= "\nتم تغيير المعلم، معلمك الجديد هو *" . teacher_name($new_teacher_id) . "*";
                                $emailMessage .= "<br>تم تغيير المعلم، معلمك الجديد هو <b>" . teacher_name($new_teacher_id) . "</b>";
                            } elseif ($language == '3') {
                                $emailMessage .= "<br>L'enseignant a changé, votre nouvel enseignant est <b>" . teacher_name($new_teacher_id) . "</b>";
                                $whatsappMessage .= "\nL'enseignant a changé, votre nouvel enseignant est *" . teacher_name($new_teacher_id) . "*";
                            }
                        }
                    } else {

                        // nothing
                        return false;
                    }
                } else {
                    $whatsappMessage = $customMessage;
                    $AppMessage = $customMessage;
                    $emailMessage = $customMessage;
                }
                if ($language == '1') {
                    $message = [
                        "lang" => $language,
                        "parentName" => $parentName,
                        "studentName" => $studentName,
                        "message" => $emailMessage,
                        "teacherName" => $teacherName,
                    ];
                } elseif ($language == '2') {
                    $message = [
                        "lang" => $language,
                        "parentName" => $parentName_ar,
                        "studentName" => $studentName_ar,
                        "message" => $emailMessage,
                        "teacherName" => $teacherName_ar,
                    ];
                } elseif ($language == '3') {

                    $message = [
                        "lang" => $language,
                        "parentName" => $parentName,
                        "studentName" => $studentName,
                        "message" => $emailMessage,
                        "teacherName" => $teacherName,
                    ];
                }


                $invoicey = SystemNotify::select('class_updates', 'appnotifiy')->first();
                if ($invoicey->appnotifiy == '1') {
                    // is push notification
                    # 1=>student {||} 2=>teacher
                    $fcmToken = fmcToken::select('token')->where([['user_id', $reciever == 0 ? $parent_id : $teacher_id], ['user_type', $reciever == 0 ? '1' : '2']])->first();
                    if (!is_null($fcmToken)) {
                        $this->sendNotification("Class notification", $AppMessage, json_decode($fcmToken->token), $add_data, priority: "high");
                    }
                    UserNotifay::create([
                        "user_id" => $reciever == 0 ? $parent_id : $teacher_id,
                        "user_type" => $reciever == 0 ? 1 : 2,
                        "type" => 3,
                        "seen" => "0",
                        "text" => $AppMessage,
                    ]);
                }

                if ($invoicey->class_updates == '1') {
                    // as parent profile
                    $settingsOFUser = UserSetting::where([['user_type', $reciever == 0 ? 'App\Models\Student' : 'App\Models\Teacher'], [
                        'user_id',
                        $reciever == 0 ? $parent_id : $teacher_id
                    ]])->get();
                    foreach ($settingsOFUser as $userSetting) {
                        if ($userSetting->key == 'class_updates_by_whatsapp' && $userSetting->value == '1') {
                            // parent want invoice to whatsapp
                            $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                            if ($managementsendmassage){
                                $this->whatsappSender(["$sendToGroupManagement", "$sendToPhoneManagement"], "$whatsappMessage");

                            }
                        }

                        if ($userSetting->key == 'class_updates_by_email' && $userSetting->value == '1') {
                            // parent want invoice to email
                            Mail::to($email)->queue(new ClassSession($message));
                            return true;
                        }
                    }
                } elseif ($invoicey->class_updates == '2') {
                    // system chat
                } elseif ($invoicey->class_updates == '3') {
                    // whatsapp
                    $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                    if ($managementsendmassage){
                        $this->whatsappSender(["$sendToGroupManagement", "$sendToPhoneManagement"], "$whatsappMessage");

                    }
                } elseif ($invoicey->class_updates == '4') {
                    // email
                    Mail::to($email)->queue(new ClassSession($message));
                    return true;
                }
            }
        } else {
            // $domain = "http:://".request()->getHttpHost()."/student/attachemet/".$session->id;
            if ($session->files) {
                $domain = route('student.attachement', base64_encode($session->id));
            }
            $studentName = $session->student->name;
            $studentName_ar = $session->student->name_ar;
            $studentTime = date('h:i A', strtotime($session->student_time));
            $teacher_id = $session->teacher_id;
            $teacherName = $session->teacher->first_name . " " . $session->teacher->last_name;
            $teacherName_ar = $session->teacher->first_name_ar . " " . $session->teacher->l_name_ar;
            $teacherTime = date('h:i A', strtotime($session->teacher_time));
            $parent_id = $session->parent->id;
            $sendToGroup = $reciever == 0 ? $session->parent->group_id : $session->teacher->group_id;
            $sendToGroupManagement = $setting->group_id;
            $sendToPhone = $reciever == 0 ? $session->parent->phone : $session->teacher->phone;
            $sendToPhoneManagement =$setting->whatsapp;
            $parentName = $session->parent->first_name . ' ' . $session->parent->last_name;
            $parentName_ar = $session->parent->first_name_ar . ' ' . $session->parent->l_name_ar;
            $email = $reciever == 0 ? $session->parent->email : $session->teacher->email;
            $language = $reciever == 0 ? $session->parent->lang : $session->teacher->lang;
            $managementsendmassage =0;
            if (is_null($customMessage)) {
                if ($type == "1") {
                    // waiting
                    if ($language == '1') {
                        $AppMessage = "Hurry up, " . $reciever == 0 ? "Teacher" : "Student" . " is waiting for you in class room "; # waiting
                        $whatsappMessage = ($reciever == 0 ? "Assalam Alaikum\n" : null) . "*Class reminder*\n\n" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " *is waiting for " . ($reciever == 0 ? $studentName : "you") . "* in class room Please hurry and join the class\n\n" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "\n\n*" . system_details()->company_name . " Support team*";
                        $emailMessage = ($reciever == 0 ? "Assalam Alaikum<br>" : null) . "*Class reminder*<br><br>" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " *is waiting for " . ($reciever == 0 ? $studentName : "you") . "* in class room Please hurry and join the class<br><br>" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "<br><br>*" . system_details()->company_name . " Support team*";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $AppMessage = "هيا " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " ينتظرك في الفصل"; # في انتظار
                        $whatsappMessage = ($reciever == 0 ? "السلام عليكم\n" : null) . "*تذكير بالفصل*\n\n" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " *ينتظر " . ($reciever == 0 ? $studentName : "ك") . "* في الفصل. يرجى الإسراع والانضمام إلى الفصل\n\n" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "\n\n*" . system_details()->company_name . " فريق الدعم*";
                        $emailMessage = ($reciever == 0 ? "السلام عليكم<br>" : null) . "*تذكير بالفصل*<br><br>" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " *ينتظر " . ($reciever == 0 ? $studentName : "ك") . "* في الفصل. يرجى الإسراع والانضمام إلى الفصل<br><br>" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "<br><br>*" . system_details()->company_name . " فريق الدعم*";
                    } elseif ($language == '3') {
                        // French Messages
                        $AppMessage_fr = "Dépêchez-vous, " . ($reciever == 0 ? "l'enseignant" : "l'étudiant") . " vous attend dans la salle de classe"; # En attente
                        $whatsappMessage_fr = ($reciever == 0 ? "Bonjour\n" : null) . "*Rappel de classe*\n\n" . ($reciever == 0 ? "L'enseignant " . $teacherName : "L'étudiant " . $studentName) . " *vous attend " . ($reciever == 0 ? $studentName : "vous") . "* dans la salle de classe. Veuillez vous dépêcher et rejoindre la classe\n\n" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "\n\n*" . system_details()->company_name . " Équipe de support*";
                        $emailMessage_fr = ($reciever == 0 ? "Bonjour<br>" : null) . "*Rappel de classe*<br><br>" . ($reciever == 0 ? "L'enseignant " . $teacherName : "L'étudiant " . $studentName) . " *vous attend " . ($reciever == 0 ? $studentName : "vous") . "* dans la salle de classe. Veuillez vous dépêcher et rejoindre la classe<br><br>" . route(($reciever == 0 ? 'student' : 'teacher') . '.session.classRoom', [base64_encode($session_id), $reciever == 0 ? '1' : '2']) . "<br><br>*" . system_details()->company_name . " Équipe de support*";
                    }
                } elseif ($type == "3") {
                    // canceled class / cancel request approved

                    if ($language == '1') {
                        $AppMessage = "Session with " . ($reciever == 0 ? "teacher " . $teacherName : "student " . $studentName) . " has been canceled and rescheduled"; # cancel
                        $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* is marked as canceled it will be made up at " . date('Y-m-d', strtotime($newData)) . "  " . date('h:i A', strtotime($newTime)) . " Please be in time" . ($reciever == 0 ? "\n\njazakallah khayrn" : null);
                        $emailMessage = "<b>DETAILS OF LESSON</b><br>The session of <b>$studentName</b> at <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> is marked as canceled it will be made up at" . date('Y-m-d', strtotime($newData)) . date('h:i A', strtotime($newTime)) . " Please be in time" . ($reciever == 0 ? "<br>jazakallah khayrn" : null);
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $newTime = date('h:i A', strtotime($newTime));
                        $timestamp = strtotime($newTime);
                        $time = Carbon::createFromTimestamp($timestamp);
                        $time->locale('ar');
                        $formattedTime = $time->translatedFormat('h:i A');
                        $AppMessage = "تم إلغاء الجلسة مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " وإعادة جدولتها"; # إلغاء
                        $whatsappMessage = "*تفاصيل الدرس*\nتم تعديل الدرس لـطالب *$studentName_ar*في *" . ($reciever == 0 ? $studentTime : $teacherTime) . "*على أنه تم إلغاؤه وسيتم تعويضه في الساعة *" . $formattedTime . " يوم *" . $newData . ". يرجى التواجد في الوقت المحدد" . ($reciever == 0 ? "\n\nجزاكم الله خيرا" : null);
                        $emailMessage = "<b>تفاصيل الدرس</b><br>تم تعديل الدرس لـطالب <b>$studentName_ar</b> في <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> على أنه تم إلغاؤه وسيتم تعويضه في $newData " . $formattedTime . " يرجى التواجد في الوقت المحدد" . ($reciever == 0 ? "<br>جزاكم الله خيرا" : null);
                    } elseif ($language == '3') {

                        // French Messages
                        $AppMessage = "La session avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été annulée et reprogrammée"; # Annuler
                        $whatsappMessage = "*DÉTAILS DE LA LEÇON*\n\nLa session de *$studentName* à *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* est marquée comme annulée et sera reprogrammée à *$newData " . date('h:i A', strtotime($newTime)) . "* Veuillez être à l'heure" . ($reciever == 0 ? "\n\njazakallah khayrn" : null);
                        $emailMessage = "<b>DÉTAILS DE LA LEÇON</b><br>La session de <b>$studentName</b> à <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> est marquée comme annulée et sera reprogrammée à $newData " . date('h:i A', strtotime($newTime)) . " Veuillez être à l'heure" . ($reciever == 0 ? "<br>jazakallah khayrn" : null);
                    }
                } elseif ($type == "4") {
                    // student absent
                    if ($language == '1') {
                        $whatsappMessage = "*CLASS UPDATE*\n*Student : $studentName*\n\nThe teacher has Marked the class for $studentName as ABSENT; because, our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.\n\n*There will be no Make-up class or adjustment in the invoice for this class.*\n\nPLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :\n" . route('student.privacy') . "\n\n*Note:* If you believe there was a mistake, feel free to contact us.";
                        $AppMessage = "Session has been marked as absent by student " . $studentName . " from teacher " . $teacherName;
                        $emailMessage = "<b>CLASS UPDATE</b><br><b>Student : $studentName</b><br><br>The teacher has Marked the class for $studentName as ABSENT; because, our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.<br><br><b>There will be no Make-up class or adjustment in the invoice for this class.</b><br><br>PLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :<br>" . route('student.privacy') . "<br><br><b>Note:</b> If you believe there was a mistake, feel free to contact us.";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $whatsappMessage = "*تحديث الحصة*\n*الطالب: $studentName_ar*\n\nقام المعلم بتسجيل الحصة لـ $teacherName_ar كغائب؛ لأن مشرفينا في " . system_details()->company_name . " لم يتلقوا أي إشعار من جانبكم على الأقل قبل ساعة واحدة على الأقل قبل موعد الحصة.\n\n*لن يكون هناك حصة بديل أو تعديل في الفاتورة لهذة الحصة.*\n\nيرجى الاطلاع على السياسة لمزيد من التفاصيل حول الغيابات:\n" . route('student.privacy') . "\n\n*ملاحظة:* إذا كنت تعتقد أن هناك خطأ، فلا تتردد في الاتصال بنا.";
                        $AppMessage = "تم تسجيل الحصة كغائبة من قبل الطالب $studentName_ar من المعلم $teacherName";
                        $emailMessage = "<b>تحديث الحصة</b><br><b>الطالب: $studentName_ar</b><br><br>قام المعلم بتسجيل الحصة لـ $teacherName_ar كغائب؛ لأن مشرفينا في " . system_details()->company_name . " لم يتلقوا أي إشعار من جانبكم على الأقل قبل ساعة واحدة على الأقل قبل موعد الحصة.<br><br><b>لن يكون هناك حصة بديل أو تعديل في الفاتورة لهذا الحصة.</b><br><br>يرجى الاطلاع على السياسة لمزيد من التفاصيل حول الغيابات:<br>" . route('student.privacy') . "<br><br><b>ملاحظة:</b> إذا كنت تعتقد أن هناك خطأ، فلا تتردد في الاتصال بنا.";
                    } elseif ($language == '3') {
                        // French Messages
                        $whatsappMessage = "*MISE À JOUR DU COURS*\n*Étudiant : $studentName*\n\nLe professeur a marqué le cours de $studentName comme absent ; parce que nos administrateurs chez " . system_details()->company_name . " n'ont pas reçu de notification de votre part au moins 1 heure avant l'heure du cours.\n\n*Il n'y aura pas de cours de rattrapage ou d'ajustement de la facture pour ce cours.*\n\nVEUILLEZ CONSULTER LA POLITIQUE POUR PLUS DE DÉTAILS SUR LES ABSENCES :\n" . route('student.privacy') . "\n\n*Remarque :* Si vous pensez qu'il y a eu une erreur, n'hésitez pas à nous contacter.";
                        $AppMessage = "La séance a été marquée comme absente par l'étudiant $studentName du professeur $teacherName";
                        $emailMessage = "<b>MISE À JOUR DU COURS</b><br><b>Étudiant : $studentName</b><br><br>Le professeur a marqué le cours de $studentName comme absent ; parce que nos administrateurs chez " . system_details()->company_name . " n'ont pas reçu de notification de votre part au moins 1 heure avant l'heure du cours.<br><br><b>Il n'y aura pas de cours de rattrapage ou d'ajustement de la facture pour ce cours.</b><br><br>VEUILLEZ CONSULTER LA POLITIQUE POUR PLUS DE DÉTAILS SUR LES ABSENCES :<br>" . route('student.privacy') . "<br><br><b>Remarque :</b> Si vous pensez qu'il y a eu une erreur, n'hésitez pas à nous contacter.";
                    }
                } elseif ($type == "5") {
                    // teacher ended class
                    if ($language == '1') {
                        $whatsappMessage = "*DETAILS OF LESSON*\n\n the session was ended *Student :* $studentName\n*Course: {$session->course_material->name}*" . (!is_null($session->summary) ? "\n*Lesson Summary:* $session->summary" : null) . (!is_null($session->homework) ? "\n---------------\n*Homework Details:* $session->homework" : null) . "\n" . (!is_null($session->files) ? "\n---------------\n*Attachement Details:* $domain" : null) . "\n*" . system_details()->company_name . " Support team*";
                        $AppMessage = "Class with teacher" . $teacherName . " has ended class with student " . $studentName; # end class
                        $emailMessage = "<b>DETAILS OF LESSON</b><br><br>Student : $studentName<br>Course: {$session->course_material->name}" . (!is_null($session->summary) ? "<br>Lesson Summary: $session->summary" : null) . (!is_null($session->homework) ? "<br>---------------<br>Homework Details: $session->homework<br>" : null) . (!is_null($session->files) ? "\n---------------\n<b>Attachement Details:</b> $domain" : null) . "\n";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $whatsappMessage = "*تفاصيل الحصة*\n\nتم انتهاء الحصة *الطالب :* $studentName_ar\n*الدورة*: {$session->course_material->name_ar}" . (!is_null($session->summary) ? "\n*ملخص الحصة:* $session->summary" : null) . (!is_null($session->homework) ? "\n---------------\n*تفاصيل الواجب:* $session->homework" : null) . "\n" . (!is_null($session->files) ? "\n---------------\n*تفاصيل المرفقات:* $domain" : null) . "\n\n*" . system_details()->company_name . " فريق الدعم*";
                        $AppMessage = "انتهت الحصة مع المعلم" . $teacherName_ar . " الحصة مع الطالب " . $studentName_ar; # انتهاء الحصة
                        $emailMessage = "<b>تفاصيل الحصة</b><br><br>الطالب : $studentName_ar<br>الدورة: {$session->course_material->name_ar}" . (!is_null($session->summary) ? "<br>ملخص الحصة: $session->summary" : null) . (!is_null($session->homework) ? "<br>---------------<br>تفاصيل الواجب: $session->homework<br>" : null) . (!is_null($session->files) ? "\n---------------\n<b>تفاصيل المرفقات:</b> $domain" : null) . "<br>";
                    } elseif ($language == '3') {
                        // French Messages
                        $whatsappMessage = "*DÉTAILS DE LA LEÇON*\n\nLa séance est terminée *Étudiant :* $studentName\n*Cours: {$session->course_material->name}" . (!is_null($session->summary) ? "\n*Résumé de la leçon :* $session->summary" : null) . (!is_null($session->homework) ? "\n---------------\n*Détails des devoirs :* $session->homework" : null) . "\n" . (!is_null($session->files) ? "\n---------------\n*Détails de la pièce jointe :* $domain" : null) . "\n\n*" . system_details()->company_name . " Équipe de soutien*";
                        $AppMessage = "La classe avec le professeur" . $teacherName . " est terminée la classe avec l'élève " . $studentName; # fin de la classe
                        $emailMessage = "<b>DÉTAILS DE LA LEÇON</b><br><br>Étudiant : $studentName<br>Cours: {$session->course_material->name}" . (!is_null($session->summary) ? "<br>Résumé de la leçon : $session->summary" : null) . (!is_null($session->homework) ? "<br>---------------<br>Détails des devoirs : $session->homework<br>" : null) . (!is_null($session->files) ? "\n---------------\n<b>Détails de la pièce jointe :</b> $domain" : null) . "<br>";
                    }
                } elseif ($type == "6") {
                    // teacher absent
                    if ($language == '1') {
                        $whatsappMessage = "*Assalamu Alikum...*\n\nPlease keep in mind that the class for *$studentName* was marked as absent from your side and there will be a deduction from your salary.\n\nPlease check out policy for more details:\n" . route('teacher.privacy') . "\n\nJzakom Allah khairan.\n\n" . system_details()->company_name . " Support team";
                        $AppMessage = "Session with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been marked as absent";
                        $emailMessage = "Please keep in mind that the class for <b>$studentName</b> was marked as absent from your side and there will be a deduction from your salary.<br>Please check out policy for more details:<br>" . route('teacher.privacy') . "<br>Jzakom Allah khairan.<br>";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $whatsappMessage = "*السلام عليكم...*\n\nيرجى أن تضع في اعتبارك أن الحصة لـ *$studentName_ar* تم تسجيلها كغياب من جانبك، وسيتم خصم من راتبك.\n\nيرجى الاطلاع على السياسة لمزيد من التفاصيل:\n" . route('teacher.privacy') . "\n\nجزاكم الله خيرا.\n\n" . system_details()->company_name . " فريق الدعم";
                        $AppMessage = "تم تسجيل الحصة مع " . $studentName_ar . " كغياب";
                        $emailMessage = "يرجى أن تضع في اعتبارك أن الحصة لـ <b>$studentName_ar</b> تم تسجيلها كغياب من جانبك، وسيتم خصم من راتبك.<br>يرجى الاطلاع على السياسة لمزيد من التفاصيل:<br>" . route('teacher.privacy') . "<br>جزاكم الله خيرا.";
                    } elseif ($language == '3') {
                        // French Messages
                        $whatsappMessage = "*Assalamu Alikum...*\n\nVeuillez garder à l'esprit que la classe pour *$studentName* a été marquée comme absente de votre part et qu'il y aura une déduction de votre salaire.\n\nVeuillez consulter la politique pour plus de détails :\n" . route('teacher.privacy') . "\n\nJzakom Allah khairan.\n\n" . system_details()->company_name . " Équipe de soutien";
                        $AppMessage = "La session avec " . $studentName . " a été marquée comme absente";
                        $emailMessage = "Veuillez garder à l'esprit que la classe pour <b>$studentName</b> a été marquée comme absente de votre part et qu'il y aura une déduction de votre salaire.<br>Veuillez consulter la politique pour plus de détails :<br>" . route('teacher.privacy') . "<br>Jzakom Allah khairan.<br>";
                    }
                } elseif ($type == "7") {
                    // teacher canceled class (auto make-up)
                    if ($language == '1') {
                        $AppMessage = "Session with " . ($reciever == 0 ? "teacher " . $teacherName : "student " . $studentName) . " has been canceled"; # cancel
                        $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* is marked as canceled it will be *made up at the end-of-course*" . ($reciever == 0 ? "\n\njazakallah khayrn" : null);
                        $emailMessage = "<b>DETAILS OF LESSON</b><br>The session of <b>$studentName</b> at <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b>is marked as canceled it will be made up at the end-of-course" . ($reciever == 0 ? " Please be in time<br>jazakallah khayrn" : null);
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $AppMessage = "تم إلغاء الحصة مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar);
                        $whatsappMessage = "*تفاصيل الحصة*\n\nتم تسجيل إلغاء الحصة لـ *$studentName_ar* في *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* وسيتم *إجراءها في نهاية الدورة*" . ($reciever == 0 ? "\n\nجزاك الله خيرا" : null);
                        $emailMessage = "<b>تفاصيل الحصة</b><br>تم تسجيل إلغاء الحصة لـ <b>$studentName_ar</b> في <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> وسيتم إجراؤها في نهاية الدورة" . ($reciever == 0 ? " يرجى التواجد في الموعد<br>جزاك الله خيرا" : null);
                    } elseif ($language == '3') {
                        // French Messages
                        $AppMessage = "La session avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'élève " . $studentName) . " a été annulée";
                        $whatsappMessage = "*DÉTAILS DE LA LEÇON*\n\nLa session de *$studentName* à *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* est marquée comme annulée et sera *reportée à la fin du cours*" . ($reciever == 0 ? "\n\nMerci beaucoup" : null);
                        $emailMessage = "<b>DÉTAILS DE LA LEÇON</b><br>La session de <b>$studentName</b> à <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> est marquée comme annulée et sera reportée à la fin du cours" . ($reciever == 0 ? " Merci beaucoup de votre compréhension<br>" : null);
                    }
                } elseif ($type == "8") {
                    // rejected cancel request
                    if ($language == '1') {
                        $AppMessage = "Your cancel request with *" . ($reciever == 0 ? "Teacher *" . $teacherName : "Student *" . $studentName) . "* has been *REJECTED*"; # cancel
                        $whatsappMessage = "Your cancel request with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been *REJECTED*. Please be on time.\n\njazakallah khayrn\n\n" . system_details()->company_name . " Support team";
                        $emailMessage = "Your cancel request with <b>" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . "</b> has been <b>REJECTED</b>. Please be on time.jazakallah khayrn <br><br><b>";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $AppMessage = "تم رفض طلب إلغائك مع *" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . "*"; # cancel
                        $whatsappMessage = "تم رفض طلب إلغائك مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " يرجى الحضور في الموعد المحدد. \n\nجزاك الله خيرا\n\n" . system_details()->company_name . " فريق الدعم";
                        $emailMessage = "تم رفض طلب إلغائك مع <b>" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . "</b>. يرجى الحضور في الموعد المحدد. جزاك الله خيرا<br><br><b>";
                    } elseif ($language == '3') {
                        // French Messages
                        $AppMessage = "Votre demande d'annulation avec *" . ($reciever == 0 ? "l'enseignant *" . $teacherName : "l'élève *" . $studentName) . "* a été *REJETÉE"; # cancel
                        $whatsappMessage = "Votre demande d'annulation avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'élève " . $studentName) . " a été *REJETÉE*. Veuillez être ponctuel.\n\nMerci beaucoup\n\n" . system_details()->company_name . " Équipe de support";
                        $emailMessage = "Votre demande d'annulation avec <b>" . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'élève " . $studentName) . "</b> a été <b>REJETÉE</b>. Veuillez être ponctuel. Merci beaucoup<br><br><b>";
                    }
                } elseif ($type == "9") {
                    $managementsendmassage = 1;
                    // cancel request
                    if ($language == '1') {
                        $AppMessage = ($reciever == 0 ? "Teacher " . $teacherName_ar : "Student " . $studentName) . " submitted a cancel request"; # cancel
                        $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . $studentTime . "* has been requested as *CANCELED* " . (!is_null($newData) ? "at " . $newData . " " . $newTime : null) . ". You can either approve or reject this request through our mobile app.\n\njazakallah khayrn";
                        $emailMessage = "<b>DETAILS OF LESSON</b><br>The session of <b>$studentName</b> at <b>" . $studentTime . "</b> has been requested as <b>CANCELED</b> at " . (!is_null($newData) ? "at " . $newData . "\ " . $newTime : null) . ". You can either approve or reject this request through our mobile app.<br>jazakallah khayrn";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $AppMessage = ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " قدّم طلب إلغاء"; # cancel
                        $whatsappMessage = "*تفاصيل الحصة*\n\nتم طلب إلغاء جلسة *$studentName_ar* في *" . $studentTime . "* " . (!is_null($newData) ? "في " . $newData . " " . $newTime : null) . ". يمكنك الموافقة على الطلب أو رفضه من خلال تطبيقنا الجوالي.\n\nجزاك الله خيرا";
                        $emailMessage = "<b>تفاصيل الحصة</b><br>تم طلب إلغاء جلسة <b>$studentName_ar</b> في <b>" . $studentTime . "</b> " . (!is_null($newData) ? "في " . $newData . " " . $newTime : null) . ". يمكنك الموافقة على الطلب أو رفضه من خلال تطبيقنا الجوالي.<br>جزاك الله خيرا";
                    } elseif ($language == '3') {
                        // French Messages
                        $AppMessage = ($reciever == 0 ? "Enseignant " . $teacherName : "Élève " . $studentName) . " a soumis une demande d'annulation"; # cancel
                        $whatsappMessage = "*DÉTAILS DE LA SESSION*\n\nLa session de *$studentName* à *" . $studentTime . "* a été demandée comme *ANNULÉE* " . (!is_null($newData) ? "à " . $newData . " " . $newTime : null) . ". Vous pouvez soit approuver ou rejeter cette demande via notre application mobile.\n\nMerci beaucoup";
                        $emailMessage = "<b>DÉTAILS DE LA SESSION</b><br>La session de <b>$studentName</b> à <b>" . $studentTime . "</b> a été demandée comme <b>ANNULÉE</b> " . (!is_null($newData) ? "à " . $newData . " " . $newTime : null) . ". Vous pouvez soit approuver ou rejeter cette demande via notre application mobile.<br>Merci beaucoup";
                    }
                } else if ($type == "10") {
                    if ($language == '1') {
                        $AppMessage = "Class with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been updated"; # cancel
                        $whatsappMessage = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* has been updated.\n" . "Session will be at " . (!is_null($newData) ? "*$newData* *$newTime*" : null) . " for " . $new_duration . " mins";
                        $emailMessage = "<b>DETAILS OF LESSON</b><br><br>The session of <b>$studentName</b> at <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> has been updated.<br>" . "Session will be at " . (!is_null($newData) ? "<b>$newData</b> <b>$newTime</b>" : null) . " for " . $new_duration . " mins";
                    } elseif ($language == '2') {
                        // Arabic Messages
                        $AppMessage = "تم تحديث الحصة مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar); # cancel
                        $whatsappMessage = "*تفاصيل الحصة*\n\nتم تحديث الحصة لـ " . $studentName_ar . ($reciever == 1 ? "*الطالب $studentName_ar*" : "*المعلم $teacherName_ar*") .
                            " في الساعة *" . ($reciever == 0 ? $studentTime : $teacherTime) . "*.\n" .
                            "ستكون الحصة في يوم " . (!is_null($newData) ? "$newData" : null) .
                            "لمدة *" . $new_duration . "* دقيقة";
                        $emailMessage = "<b>تفاصيل الحصة</b><br><br>تم تحديث الحصة لـ <b>$studentName_ar</b> في <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b>.\n" . "ستكون الحصة في " . (!is_null($newData) ? "<b>$newData</b>" : null) . " لمدة " . $new_duration . " دقيقة";
                    } elseif ($language == '3') {
                        // French Messages
                        $AppMessage = "Cours avec " . ($reciever == 0 ? "Enseignant " . $teacherName : "Élève " . $studentName) . " a été mis à jour"; # cancel
                        $whatsappMessage = "*DÉTAILS DE LA SESSION*\n\nLa session de *$studentName* à *" . ($reciever == 0 ? $studentTime : $teacherTime) . "* a été mise à jour.\n" . "La session sera à " . (!is_null($newData) ? "*$newData* *$newTime*" : null) . " pour " . $new_duration . " minutes";
                        $emailMessage = "<b>DÉTAILS DE LA SESSION</b><br><br>La session de <b>$studentName</b> à <b>" . ($reciever == 0 ? $studentTime : $teacherTime) . "</b> a été mise à jour.<br>" . "La session sera à " . (!is_null($newData) ? "<b>$newData</b> <b>$newTime</b>" : null) . " pour " . $new_duration . " minutes";
                    }
                    if (!is_null($new_teacher_id)) {
                        if ($language == '1') {
                            $whatsappMessage .= "\nTeacher has changed, your new teacher is *" . teacher_name($new_teacher_id) . "*";
                            $emailMessage .= "<br>Teacher has changed, your new teacher is <b>" . teacher_name($new_teacher_id) . "</b>";
                        } elseif ($language == '2') {
                            // Arabic Messages
                            $whatsappMessage .= "\nتم تغيير المعلم، معلمك الجديد هو *" . teacher_name($new_teacher_id) . "*";
                            $emailMessage .= "<br>تم تغيير المعلم، معلمك الجديد هو <b>" . teacher_name($new_teacher_id) . "</b>";
                        } elseif ($language == '3') {
                            // French Messages
                            $whatsappMessage .= "\nLe professeur a changé, votre nouveau professeur est *" . teacher_name($new_teacher_id) . "*";
                            $emailMessage .= "<br>Le professeur a changé, votre nouveau professeur est <b>" . teacher_name($new_teacher_id) . "</b>";
                        }
                    }
                } else {
                    // nothing
                    return false;
                }
            } else {
                $whatsappMessage = $customMessage;
                $AppMessage = $customMessage;
                $emailMessage = $customMessage;
            }
            if ($language == '1') {
                $message = [
                    "lang" => $language,
                    "parentName" => $parentName,
                    "studentName" => $studentName,
                    "message" => $emailMessage,
                    "teacherName" => $teacherName,
                ];
            } elseif ($language == '2') {
                $message = [
                    "lang" => $language,
                    "parentName" => $parentName_ar,
                    "studentName" => $studentName_ar,
                    "message" => $emailMessage,
                    "teacherName" => $teacherName_ar,
                ];
            } elseif ($language == '3') {
                $message = [
                    "lang" => $language,
                    "parentName" => $parentName,
                    "studentName" => $studentName,
                    "message" => $emailMessage,
                    "teacherName" => $teacherName,
                ];
            }
            $invoicey = SystemNotify::select('class_updates', 'appnotifiy')->first();
            if ($invoicey->appnotifiy == '1') {
                // is push notification
                # 1=>student {||} 2=>teacher
                $fcmToken = fmcToken::select('token')->where([['user_id', $reciever == 0 ? $parent_id : $teacher_id], ['user_type', $reciever == 0 ? '1' : '2']])->first();
                if (!is_null($fcmToken)) {
                    $this->sendNotification("Class notification", $AppMessage, json_decode($fcmToken->token), [], priority: "high");
                }
                UserNotifay::create([
                    "user_id" => $reciever == 0 ? $parent_id : $teacher_id,
                    "user_type" => $reciever == 0 ? 1 : 2,
                    "type" => 3,
                    "seen" => "0",
                    "text" => $AppMessage,
                ]);
            }

            if ($invoicey->class_updates == '1') {
                // as parent profile
                $settingsOFUser = UserSetting::where([['user_type', $reciever == 0 ? 'App\Models\Student' : 'App\Models\Teacher'], [
                    'user_id',
                    $reciever == 0 ? $parent_id : $teacher_id
                ]])->get();
                foreach ($settingsOFUser as $userSetting) {
                    if ($userSetting->key == 'class_updates_by_whatsapp' && $userSetting->value == '1') {
                        // parent want invoice to whatsapp

                        $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                        if ($managementsendmassage){
                            $this->whatsappSender(["$sendToGroupManagement", "$sendToPhoneManagement"], "$whatsappMessage");

                        }
                    }

                    if ($userSetting->key == 'class_updates_by_email' && $userSetting->value == '1') {
                        // parent want invoice to email

                        Mail::to($email)->queue(new ClassSession($message));
                        return true;
                    }
                }
            } elseif ($invoicey->class_updates == '2') {
                // system chat
            } elseif ($invoicey->class_updates == '3') {
                // whatsapp
                $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                if ($managementsendmassage){
                    $this->whatsappSender(["$sendToGroupManagement", "$sendToPhoneManagement"], "$whatsappMessage");

                }
            } elseif ($invoicey->class_updates == '4') {
                // email
                // return $emailData['parentName'];

                Mail::to($email)->queue(new ClassSession($message));
                return true;
            }
        }
    }

    function checkTeacherSchedule($member_course)
    {
        //        return $member_course;
        $t_schedule = json_decode($member_course->t_schedule);

        $s_schedule = json_decode($member_course->schedule);

        // If you need the filtered array to be re-indexed with consecutive numeric keys
        $new_t_schedule = [];
        foreach ($s_schedule as $filteredArr) {

            $teacher_tz = teacher_tz($member_course->teacher_id); # get tz from DB
            $parent_tz = parent_tz($member_course->parent_id); # get tz from DB
            $new_filter_arr_time = convertTimeByTimezone($filteredArr->time, $parent_tz, $teacher_tz);

            $timeParts = explode(':', $filteredArr->time); // time according to teacher timezone
            $currentDate = Carbon::parse("$timeParts[0]:$timeParts[1]", 'UTC'); // Current date and time
            $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($parent_tz, $teacher_tz));

            if ($convertedTime->isSameDay()) {
                $new_filter_arr_value = $filteredArr->value;
            } else if ($convertedTime->isNextDay()) {
                $newindex = (day_name_fun($filteredArr->value) + 8) % 7;
                $new_filter_arr_value = day_name($newindex, 'short');
            } else {
                $newindex = (day_name_fun($filteredArr->value) + 6) % 7;
                $new_filter_arr_value = day_name($newindex, 'short');
            }

            $filteredArr->time = $new_filter_arr_time;
            $filteredArr->value = $new_filter_arr_value;
            $new_t_schedule[] = $filteredArr;
            // Iterate through each element of the arrays
        }

        if (is_null($t_schedule)) {
            $member_course->t_schedule = json_encode($new_t_schedule);
            $member_course->save();
            return "Teacher Schedule Not Found, Schedule Reset";
        }

        if (count($new_t_schedule) != count($t_schedule)) {
            $member_course->t_schedule = json_encode($new_t_schedule);
            $member_course->save();
            return "Different Count, Schedule Reset";
        }

        foreach ($new_t_schedule as $key => $value) {
            // Compare each key and value
            if (!array_key_exists($key, $t_schedule)) {
                $member_course->t_schedule = json_encode($new_t_schedule);
                $member_course->save();
                return "key changed";
            } else {
                if ($value != $t_schedule[$key]) {
                    $member_course->t_schedule = json_encode($new_t_schedule);
                    $member_course->save();
                    return "value changed";
                }
            }
        }
    }

    function getTimezoneDiff($tz1, $tz2 = 'UTC')
    {
        // Get the time difference from $tz1 to $tz2
        $diff1 = $this->getDifferenceInHours($tz1, $tz2);

        // Get the time difference from $tz2 to $tz1
        $diff2 = $this->getDifferenceInHours($tz2, $tz1);

        // Return the maximum absolute difference
        return max(abs($diff1), abs($diff2)) * ($diff1 <=> $diff2);
    }

    function getDifferenceInHours($tz1, $tz2)
    {
        $tz1_time = $this->getCurrentTimeInTimezone($tz1);
        $tz2_time = $this->getCurrentTimeInTimezone($tz2);
        return $tz1_time->diffInHours($tz2_time);
    }

    function getCurrentTimeInTimezone($timezone)
    {
        $local = Carbon::now($timezone);
        $local_offset = $local->getOffset() / 3600;
        $local->addHours($local_offset);
        return $local;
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
                }])->where('parent_id', $id)->whereDate('student_date', '>=', Carbon::now($user->timezone)->format('Y-m-d'))->get());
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

            if ($type == 'parent')
                $newAdminTimeDate = convertTimeZone($session_datetime, $updated_timezone, $system_tz);
            else if ($type == 'admin')
                $newAdminTimeDate = convertTimeZone($session_datetime, $system_tz, $updated_timezone);

            if ($type != 'admin') {
                if (is_null($session->group_id) && $type == 'parent') {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $updated_timezone, teacher_tz($session->teacher_id));
                } else if ($type == 'teacher') {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $teacher_tz, $updated_timezone);
                } else {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $updated_timezone, teacher_tz($session->member_course_session->teacher_id));
                }
            }

            if ($type == 'parent') {
                $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                    ->where([['teacher_id', $user->id], ['family_member_id', '!=', $session->student_id]])
                    ->whereHas('member_course', function ($query) {
                        $query->whereIn('status', ['0', '1', '2', '3']);
                    })
                    ->get();
                $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                    ->where([['teacher_id', $user->id], ['student_id', '!=', $session->student_id]])
                    ->whereIn('class_status', ['0', '1', '2', '3'])
                    ->get();

                $result = checkAvailablitiyTeacher($newTeacherTimeDate, $session->duration, $default_courses, $check_sessions);
                if (!$result[0]) {
                    DB::rollback();
                    return redirect()->route($route, $id)->with('danger', $result[1]);
                }
            }

            if ($type == 'parent') {
                if (is_null($session->teacher_id) && is_null($session->member_course_session->teacher_id)) {
                    $updated_data = [
                        'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                        'admin_time' => date('H:i', strtotime($newAdminTimeDate)),
                    ];
                } else {
                    $updated_data = [
                        'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                        'admin_time' => date('H:i', strtotime($newAdminTimeDate)),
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
                    'admin_time' => date('H:i', strtotime($newAdminTimeDate)),
                ];
            }

            if (is_null($session->group_id) || $type == 'teacher') {
                MemberCourseDetails::find($session->id)->update($updated_data);
            } else {
                $group_session = MemberCourseDetails::find($type != 'admin' ? $session->member_course_session->id : $session->id);
                $group_session->update($updated_data);
            }
        }

        return redirect()->route($route, $id)->with('success', 'User Timezone Updated Successfully');
    }

    public function createInvoiceSessions($id, $parent_id)
    {
        $member_course = MemberCourse::where('id', $id)->first();
        $parent = Student::where('id', $parent_id)->first();
        $prfix = substr(system_details()->company_name, 0, 2);
        $serialNumbers = Invoice::pluck('serial')->toArray();
        do {
            $serialNumber = $prfix . random_int(10000, 99999);
        } while (in_array($serialNumber, $serialNumbers));
        $invoice = new Invoice();
        $invoice->serial = $serialNumber;
        $invoice->price = $member_course->price;
        $invoice->currency = $parent->currency;
        $invoice->status = 0;
        $invoice->fees = round($parent->fees, 1) / 100;
        $invoice->due_date = date('Y-m-d', time());
        $invoice->parent_id = $parent->id;
        $invoice->member_course_id = ["$member_course->id"];
        $invoice->save();
        $this->sendInvoiceNotificationByAllMethods($parent->id, $invoice->id);
    }

    public function renew_course($class_id)
    {
        try {
            DB::beginTransaction();
            $course_memebr_id = MemberCourseDetails::select('day', 'student_id', 'student_date', 'member_course_id', 'teacher_id', 'parent_id', 'status')->find($class_id);
            $old_course = MemberCourse::find($course_memebr_id->member_course_id);
            $old_course->update([
                'status' => '5',
            ]);
            MemberCourseDetails::where('member_course_id', $course_memebr_id->member_course_id)->update([
                'class_status' => '5',
            ]);
            # 1-> Non-Recurring ## 2-> Recurring
            $parent = Student::select('first_name', 'last_name', 'id', 'invoice_type', 'currency', 'payment_method', 'total_hour', 'timezone', 'invoice_payment_type', 'course_type', 'invoice_day', 'fees', 'hour_rate')->find($course_memebr_id->parent_id);
            $teacher = Teacher::select('first_name', 'last_name', 'id', 'timezone')->find($course_memebr_id->teacher_id);
            ////////////////////
            $group_seeting = Setting::first();
            $student_name = FamilyMembers::where('id', $course_memebr_id->student_id)->first();
            $teacherName = $teacher->first_name . " " . $teacher->last_name;
            $sendToGroup = $group_seeting->group_id;
            $sendToGroupName = $group_seeting->group_name;
            $sendToPhone = $group_seeting->phone;
            $parentName = $parent->first_name . ' ' . $parent->last_name;
            $email_manager = $group_seeting->backup_email;
            $parent_hour_rate = $parent->hour_rate;

            ///////////////////
            $total_hour_parent_duration = $parent->total_hour * 60;
            $unseen_total_course_duration = 0;
            $teacher_tz = $teacher->timezone; # get tz from DB
            $parent_tz = $parent->timezone; # get parent tz from DB
            $system_tz = system_tz(); # get system tz from DB
            if ($parent->invoice_type == '2' && $old_course->has_invoice != -1) {
                // is recurring
                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber__course = $prfix . random_int(10000, 99999);
                while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                    $serialNumber__course = $prfix . random_int(10000, 99999);
                }
                $default_course = $old_course->default_course;
                $inputs = [];
                if (is_null($default_course)) {
                    $data = [
                        "member_course_id" => $old_course->id,
                        "total_hours" => $old_course->total_hours,
                        "price" => $old_course->price,
                        "family_member_id" => $old_course->family_member_id,
                        "parent_id" => $old_course->parent_id,
                        "teacher_id" => $old_course->teacher_id,
                        "parent_hour_rate" => $old_course->parent_hour_rate,
                        "teacher_hour_rate" => $old_course->teacher_hour_rate,
                        "course_id" => $old_course->course_id,
                        "schedule" => $old_course->schedule,
                        "deleted_at" => $old_course->deleted_at,
                        "created_at" => $old_course->created_at,
                        "updated_at" => $old_course->updated_at,
                    ];
                    $default_course = DefaultMemberCourse::create($data);
                }
                $inputs['schedule'] = $default_course->schedule;
                $inputs['price'] = $default_course->price;
                $inputs['family_member_id'] = $default_course->family_member_id;
                $inputs['parent_id'] = $default_course->parent_id;
                $inputs['teacher_id'] = $default_course->teacher_id;
                $inputs['parent_hour_rate'] = $default_course->parent_hour_rate;
                $inputs['teacher_hour_rate'] = $default_course->teacher_hour_rate;
                $inputs['course_id'] = $default_course->course_id;
                $inputs['serial'] = $serialNumber__course;
                $inputs['status'] = '2';
                $inputs['has_invoice'] = '0';
                $new_course = MemberCourse::create($inputs);

                $default_course->member_course_id = $new_course->id;
                $default_course->save();
                $last_session = $course_memebr_id;  # last session in previous course
                $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
                $last_session__date = $last_session->student_date; # date of last session
                $searchValue = $last_session__day;
                $collection = json_decode($new_course->schedule, true);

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
                    $specificDate = Carbon::create($last_session__date)->copy()->addDay(); // Replace with your desired date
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
                $course_type = $parent->course_type;
                $max_course_duration = $default_course->total_hours * 60;
                //                $max_course_session = $default_course->total_hours;
                $startDate = Carbon::parse($course_memebr_id->student_date)->addDay();
                $currentDate = $startDate->copy();
                $total_course_duration = 0;
                $dates = [];
                $counter = 0;
                $total_course_session = 0;
                $total_course_sess = 0;
                if ($course_type == "0") {
                    if ($parent->invoice_day == '1') {
                        $currentDate = Carbon::parse($course_memebr_id->student_date)->setDay($parent->invoice_day)->addMonth();
                    } else {
                        $currentDate = Carbon::parse($course_memebr_id->student_date)->setDay($parent->invoice_day);
                    }

                    $invoice_date = $currentDate->copy()->subDay()->addMonth();

                    $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
                } else if ($course_type == "1") {
                    $condition = $total_course_duration < $max_course_duration;
                } else if ($course_type == "3") {
                    // session
                    // Add condition to check if the total session  is less than from total session
                    $condition = $total_course_sess < $new_course->total_hours;
                } else {
                    session()->flash('danger', 'Unknown Course Type, please Ensure the course type from the parent profile');
                    return redirect()->back()->withInput();
                }

                while ($condition) {
                    foreach (json_decode($new_course->schedule, true) as $item) {
                        // Check if the value is present and matches the current day's English day name
                        if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                            if (!$item['time']) {
                                session()->flash('danger', 'someting went wrong times field on schedual is missing');
                                return back()->withInput();
                            }

                            if (!$item['duration']) {
                                session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                                return back()->withInput();
                            }

                            if ($course_type == "1") {
                                if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                    $remaining = $max_course_duration - $total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $total_course_duration += $remaining;
                                } else {
                                    $total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            } else if ($course_type == "3") {
                                if ($total_course_sess > $new_course->total_hours) {
                                    $remaining = $new_course->total_hours - $total_course_sess;
                                    $dates[$counter]['duration'] = $remaining;
                                    $total_course_session += $remaining;
                                } else {
                                    $total_course_sess += 1;
                                    $total_course_session += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                            $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                            $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                            $dates[$counter]['time'] = $item['time'];
                            $counter++;
                        }
                    }
                    $currentDate->addDay();
                    if ($course_type == "0") {
                        $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
                    } else if ($course_type == "1") {
                        $condition = $total_course_duration < $max_course_duration;
                    } else if ($course_type == "3") {
                        // sessions
                        $condition = $total_course_sess < $new_course->total_hours;
                    }
                }

                $total_member_course_hours = $total_course_duration / 60;
                if ($course_type == "0") {
                    $total_member_course_price = $parent->hour_rate * $total_member_course_hours; # price of course
                } else if ($course_type == "1") {
                    $total_member_course_price = $parent->hour_rate * $total_member_course_hours; # price of course
                } else if ($course_type == "3") {
                    // session
                    $total_member_course_price = $parent_hour_rate * $new_course->total_hours;
                }
                if ($course_type != "3") {
                    $new_course->price = $total_member_course_price;
                    $new_course->total_hours = $total_member_course_hours;
                }
                $new_course->save();
                foreach ($dates as $schedual_item) {

                    $date = date("Y-m-d", strtotime($schedual_item['date']));
                    $time = date("H:i", strtotime($schedual_item['time']));

                    $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                    $duration = $schedual_item['duration'];
                    $teacher_id = $teacher->id;
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id'] = $parent->id;
                    $classesinputs['student_id'] = $course_memebr_id->student_id;
                    $classesinputs['teacher_id'] = $teacher_id;
                    $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date'] = $student_time;
                    $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                    $classesinputs['student_time'] = $student_time;
                    $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                    $classesinputs['day'] = day_code($schedual_item['name']);
                    $classesinputs['duration'] = $duration;
                    $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status'] = 2; # Status of payment (course status)
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $old_course->course_id;
                    $classesinputs['member_course_id'] = $new_course->id;
                    MemberCourseDetails::create($classesinputs);
                }

                if ($parent->invoice_payment_type == '1' && $parent->course_type == 1) {
                    //it is automaticly
                    $prfix = substr(system_details()->company_name, 0, 2);
                    $serialNumber = $prfix . random_int(10000, 99999);
                    while (Invoice::where('serial', $serialNumber)->exists()) {
                        $serialNumber = $prfix . random_int(10000, 99999);
                    }
                    $invoice = new Invoice();
                    $invoice->serial = $serialNumber;
                    $invoice->price = $new_course->price;
                    $invoice->additional = 0;
                    $invoice->discount = 0;
                    $invoice->currency = $parent->currency;
                    $invoice->fees = $parent->fees / 100;
                    $invoice->status = 0;
                    $invoice->due_date = date('Y-m-d', time());
                    $invoice->parent_id = $parent->id;
                    $invoice->member_course_id = ["$new_course->id"];
                    $invoice->save();
                    $new_course->has_invoice = $invoice->id;
                    $new_course->save();
                } else {
                    // is 2 => manually invoice


                }

            } else {
                $studentName = $student_name->name; // Replace with actual data
                $emailMessage = "
                         The course of <b>{$studentName}</b> from Family.<br>
                         <b>{$parentName}</b> with Teacher  <b>{$teacherName} is completed </b>   " . ($parent->invoice_type == '2' ? "<br>" : "This Family is Non-Recurring. The Course was stopped.") . "<br>
                        ";
                $emailData = [
                    "message" => $emailMessage,
                ];
                $whatsappMessage = "*Assalamu Alikum*\n\nThe course of student *$studentName* from Family *" . $parentName . "* with Teacher *$teacherName* is completed \n*" . "This Family is Non-Recurring The Course was stopped \n\n" . system_details()->company_name . "* Support team";
                $this->sendRecurringAndNonRecurring($email_manager, $sendToPhone, $sendToGroup, $whatsappMessage, $emailData);
            }
            $studentName = $student_name->name; // Replace with actual data
            $emailMessage = "
                         The course of <b>{$studentName}</b> from Family.<br>
                         <b>{$parentName}</b> with Teacher  <b>{$teacherName} is completed </b>   " . ($parent->invoice_type == '2' ? "<br>" : "This Family is Non-Recurring. The Course was stopped.") . "<br>
                        ";
            $emailData = [
                "message" => $emailMessage,
            ];
                $whatsappMessage = "*Assalamu Alikum*\n\nThe course of student *$student_name->name* from Family *" . $parentName . "* with Teacher *$teacherName* is completed \n*" . $parent->invoice_type == '2' ?  "\n": "This Family is Non-Recurring The Course was stopped \n\n" . system_details()->company_name . "* Support team";
            $this->sendRecurringAndNonRecurring($email_manager, $sendToPhone, $sendToGroup, $whatsappMessage, $emailData);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function renew_courseS($class_id, &$course_changes)
    {

        $course_memebr_id = MemberCourseDetails::select('day', 'student_id', 'student_date', 'member_course_id', 'teacher_id', 'parent_id', 'status')->find($class_id);
        $old_course = MemberCourse::find($course_memebr_id->member_course_id);
        $total_sessions = MemberCourseDetails::where('member_course_id', $course_memebr_id->member_course_id)->get();
        $pare = Student::find($course_memebr_id->parent_id);
        $sumDuration = 0;
        foreach ($total_sessions as $total_session) {
            if ($total_session->status == '8' || $total_session->status == '3' || $total_session->status == '4') {
                $sumDuration += $total_session->duration;
            }
        }
        $total_hour_to_student = ($sumDuration / 60) * $pare->hour_rate;
        if ($old_course->status == '5') {
            return redirect()->back();
        }
        $old_course->update([
            'status' => '5',
            'price' => $total_hour_to_student,
        ]);
        MemberCourseDetails::where('member_course_id', $course_memebr_id->member_course_id)->update([
            'class_status' => '5',
        ]);
        # 1-> Non-Recurring ## 2-> Recurring
        $parent = Student::select('first_name', 'last_name', 'id', 'invoice_type', 'currency', 'payment_method', 'total_hour', 'hour_rate', 'timezone', 'invoice_payment_type', 'course_type', 'invoice_day', 'fees')->find($course_memebr_id->parent_id);
        $teacher = Teacher::select('first_name', 'last_name', 'id', 'timezone')->find($course_memebr_id->teacher_id);
        $group_seeting = Setting::first();
        $student_name = FamilyMembers::where('id', $course_memebr_id->student_id)->first();
        $teacherName = $teacher->first_name . " " . $teacher->last_name;
        $teacherName_ar = $teacher->first_name_ar . " " . $teacher->l_name_ar;
        $sendToGroup = $group_seeting->group_id;

        $sendToPhone = $group_seeting->phone;
        $parentName = $parent->first_name . ' ' . $parent->last_name;
        $parentName_ar = $parent->first_name_ar . ' ' . $parent->l_name_ar;
        $email_manager = $group_seeting->backup_email;
        // $student = FamilyMembers::where('parent_id',$parent->id)->count();
        $stude = FamilyMembers::where('parent_id', $parent->id)->count();
        // $hour_for_student = $parent->total_hour / $stude;
        // dd( $parent->total_hour);
        $unseen_total_course_duration = 0;
        $total_course_duration = 0;
        $total_hour_parent_duration = $parent->total_hour * 60;
        $teacher_tz = $teacher->timezone; # get tz from DB
        $parent_tz = $parent->timezone; # get parent tz from DB
        $system_tz = system_tz(); # get system tz from DB
        $currentDate_all = $this->Start_new_date($parent->id);
        $largestStudentDates = Carbon::parse($currentDate_all)->addDay();
        $currentDate = $largestStudentDates->copy();
        $total_member_course_hours = $total_course_duration / 60;
        $total_member_course_hours = $total_course_duration / 60;
        if ($parent->invoice_type == '2' && $parent->course_type == '2') {
            // is recurring
            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            $default_course = $old_course->default_course;
            $inputs = [];
            if (is_null($default_course)) {
                $data = [
                    "member_course_id" => $old_course->id,
                    "total_hours" => $old_course->total_hours,
                    "price" => $old_course->price,
                    "family_member_id" => $old_course->family_member_id,
                    "parent_id" => $old_course->parent_id,
                    "teacher_id" => $old_course->teacher_id,
                    "parent_hour_rate" => $old_course->parent_hour_rate,
                    "teacher_hour_rate" => $old_course->teacher_hour_rate,
                    "course_id" => $old_course->course_id,
                    "schedule" => $old_course->schedule,
                    "deleted_at" => $old_course->deleted_at,
                    "created_at" => $old_course->created_at,
                    "updated_at" => $old_course->updated_at,
                ];
                $default_course = DefaultMemberCourse::create($data);
            }
            $inputs['schedule'] = $default_course->schedule;
            $inputs['family_member_id'] = $default_course->family_member_id;
            $inputs['parent_id'] = $default_course->parent_id;
            $inputs['teacher_id'] = $default_course->teacher_id;
            $inputs['parent_hour_rate'] = $default_course->parent_hour_rate;
            $inputs['teacher_hour_rate'] = $default_course->teacher_hour_rate;
            $inputs['price'] = $default_course->price;
            $inputs['course_id'] = $default_course->course_id;
            $inputs['serial'] = $serialNumber__course;
            $inputs['start_date'] = $largestStudentDates->format('Y-m-d');
            $inputs['status'] = '2';
            $inputs['has_invoice'] = '0';
            $inputs['update_hours'] = $old_course->total_hours;
            $inputs['total_hours'] = $old_course->total_hours;
            $new_course = MemberCourse::create($inputs);
            $default_course->member_course_id = $new_course->id;
            $default_course->save();
            $course_type = $parent->course_type;
            $max_course_duration = $old_course->total_hours * 60;
            $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
            $dates = [];
            $counter = 0;
            while ($condition) {
                foreach (json_decode($new_course->schedule, true) as $item) {
                    // Check if the value is present and matches the current day's English day name
                    if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                        if (!$item['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }
                        if (!$item['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                        }
                        if ($total_course_duration >= $max_course_duration) {
                            if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $unseen_total_course_duration += $remaining;
                            } else {
                                $unseen_total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        } else {
                            if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                $remaining = $max_course_duration - $total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $total_course_duration += $remaining;
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        }
                        $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                        $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                        $dates[$counter]['time'] = $item['time'];
                        // $dates[$counter]['duration'] = $item['duration'];
                        $counter++;
                    }
                }
                $currentDate->addDay();
                if ($course_type == "2") {
                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                }
            }
            $total_member_course_price = $parent->hour_rate * $default_course->total_hours;;
            $new_course->price = $total_member_course_price;
            $new_course->save();
            foreach ($dates as $schedual_item) {
                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));
                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)
                $duration = $schedual_item['duration'];
                $teacher_id = $teacher->id;

                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id'] = $parent->id;
                $classesinputs['student_id'] = $course_memebr_id->student_id;
                $classesinputs['teacher_id'] = $teacher_id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = day_code($schedual_item['name']);
                $classesinputs['duration'] = $duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['class_status'] = 2; # Status of payment (course status)
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $old_course->course_id;
                $classesinputs['member_course_id'] = $new_course->id;
                MemberCourseDetails::create($classesinputs);
            }
            $course_changes[] = $new_course->id;

            $studentName = $student_name->name; // Replace with actual data
            $emailMessage = "
                         The course of <b>{$studentName}</b> from Family.<br>
                         <b>{$parentName}</b> with Teacher  <b>{$teacherName} is completed </b>
                        ";
            $emailData = [
                "message" => $emailMessage,
            ];
            $whatsappMessage = "*Assalamu Alikum*\n\nThe course of student *$student_name->name* from Family *" . $parentName . "* with Teacher *$teacherName* is completed \n\n*" . system_details()->company_name . "* Support team";

            $this->sendRecurringAndNonRecurring($email_manager, $sendToPhone, $sendToGroup, $whatsappMessage, $emailData);
        }
    }

    public function Start_new_date($id)
    {
        $student = Student::where('course_type', 2)->find($id);
        $course_memebr_ = MemberCourseDetails::where('parent_id', $student->id)->get();
        $distinct_course_ids = MemberCourse::select('id')->where('parent_id', $student->id)->pluck('id');
        $course_member_ids = collect();
        foreach ($distinct_course_ids as $distinct_course) {
            $first_ids = MemberCourseDetails::where('member_course_id', $distinct_course)->get();
            $course_member_ids = $course_member_ids->merge($first_ids);
        }
        $total = 0;
        foreach ($distinct_course_ids as $distinct_course_id) {
            $total += $this->collect_hours($distinct_course_id);
        }
        $duyr = 0;
        $largestStudentDate = null;
        $startDates = null;
        foreach ($course_member_ids as $index => $session) {
            if (($session->status == 8 || $session->status == 4) && $duyr <= $total) {
                $duyr = ($session->duration + $duyr * 60) / 60;
                if ($largestStudentDate === null || $session->student_date > $largestStudentDate) {
                    $largestStudentDate = $session->student_date;
                }
            }
        }

        return $largestStudentDate;
    }

    ////////////////////////////////////////

    public function collect_hours($id)
    {
        $hours = MemberCourseDetails::where('member_course_id', $id)->get();
        //   $total = Student::find(1);
        //   dd($total);
        //   $parent->total_hour;
        //   dd($parent);
        $houre_collection = 0;
        foreach ($hours as $hour) {
            if ($hour->status == 8 || $hour->status == 4) {
                $houre_collection += $hour->duration / 60;
            }
        }
        return $houre_collection;
    }
    ////////////////////

    # --------------------DeleteDirectoryContent------------------

    public function removeDirContent(string $dir): void
    {
        try {
            $it = new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS);
            $files = new RecursiveIteratorIterator(
                $it,
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $file) {
                if ($file->isDir()) {
                    rmdir($file->getPathname());
                } else {
                    unlink($file->getPathname());
                }
            }
        } catch (UnexpectedValueException) {
        }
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
            'status' => TRUE,
            'message' => $message,
            'data' => $data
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
            'status' => FALSE,
            'message' => $errors,
            'data' => $data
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

    public function sendCourseUpdateByAllMethods($corse_id, $status, $courseupdate, $customMessage = null, $reciever = 0)
    {

        // $type must in [0=inactive 1=>active, 2=>active&unpiad, 3=>suspend, 4=>indebt, 5=>complated, 6=>course_edit]
        // $reciever [0=>student, 1=>teacher]
        $drop = Dropdowncourse::first();
        $member_course = MemberCourse::with('teacher', 'course', 'parent', 'family_member')->find($corse_id);
        $originalArray = $member_course->schedule;
        $arrays = json_decode($originalArray, true);
        $language = $reciever == 0 ? $member_course->parent->lang : $member_course->teacher->lang;
        //        return gettype($array);
        $filteredArray_new = [];
        foreach ($arrays as $filteredArr) {
            $teacher_tz = teacher_tz($member_course->teacher->id);
            $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $member_course->parent->timezone, $teacher_tz);

            $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
            $currentDate = Carbon::parse("$timeParts[0]:$timeParts[1]", 'UTC'); // Current date and time
            $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($member_course->parent->timezone, $teacher_tz));

            if ($convertedTime->isSameDay()) {
                $new_filter_arr_value = $filteredArr['value'];
            } else if ($convertedTime->isNextDay()) {
                $newindex = (day_name_fun($filteredArr['value']) + 8) % 7;
                $new_filter_arr_value = day_name($newindex, 'short');
            } else {
                $newindex = (day_name_fun($filteredArr['value']) + 6) % 7;
                $new_filter_arr_value = day_name($newindex, 'short');
            }

            $filteredArr['time'] = $new_filter_arr_time;
            $filteredArr['value'] = $new_filter_arr_value;
            $filteredArray_new[] = $filteredArr;
        }
        $student_schedule_msg = '';
        $student_schedule_whatsapp = '';
        $student_schedule_msg_app = '';
        foreach ($arrays as $entry) {
            // Concatenate the "value" and "time" properties into the result string
            $student_schedule_msg .= "<b>" . day_name(day_name_fun($entry['value'])) . " " . date("h:i A", strtotime($entry['time'])) . " - (" . $entry['duration'] . " mins)</b>" . ", ";
            $student_schedule_whatsapp .= "*" . day_name(day_name_fun($entry['value'])) . " " . date("h:i A", strtotime($entry['time'])) . " - (" . $entry['duration'] . " mins)*" . ", ";
            $student_schedule_msg_app .= day_name(day_name_fun($entry['value'])) . " " . date("h:i A", strtotime($entry['time'])) . " - (" . $entry['duration'] . " mins)" . ", ";
        }
        $student_schedule_msg = substr($student_schedule_msg, 0, -2);
        $student_schedule_whatsapp = substr($student_schedule_whatsapp, 0, -2);
        $student_schedule_msg_fr = '';
        $student_schedule_whatsapp_fr = '';
        foreach ($arrays as $entry) {
            // Concatenate the "value" and "time" properties into the result string
            $student_schedule_msg_fr .= "<b>" . day_name_fr($entry['value']) . " " . date("H:i A", strtotime($entry['time'])) . " - (" . $entry['duration'] . " mins)</b>" . ", ";
            $student_schedule_whatsapp_fr .= "*" . day_name_fr($entry['value']) . " " . date("H:i A", strtotime($entry['time'])) . " - (" . $entry['duration'] . " mins)*" . ", ";
        }
        $student_schedule_msg_fr = substr($student_schedule_msg_fr, 0, -2);
        $student_schedule_whatsapp_fr = substr($student_schedule_whatsapp_fr, 0, -2);
        $student_schedule_msg_ar = '';
        $student_schedule_whatsapp_ar = '';
        foreach ($arrays as $entry) {
            $time = Carbon::createFromFormat('H:i', $entry["time"]);
            $formattedTimess = $time->locale('ar')->isoFormat('hh:mm A');
            // Concatenate the "value" and "time" properties into the result string
            $student_schedule_msg_ar .= "<b>" . day_name_ar($entry['value']) . " " . $formattedTimess . " - (" . $entry['duration'] . " دقيقة)</b>, ";
            $student_schedule_whatsapp_ar .= "*" . day_name_ar($entry['value']) . " " . $formattedTimess . " - (" . $entry['duration'] . " دقيقة)*, ";
        }
        $student_schedule_msg_ar = substr($student_schedule_msg_ar, 0, -2);
        $student_schedule_whatsapp_ar = substr($student_schedule_whatsapp_ar, 0, -2);
        $teacher_schedule_msg = '';
        $teacher_schedule_whatsapp = '';
        $teacher_schedule_msg_app = '';
        foreach ($filteredArray_new as $entry) {
            $teacher_schedule_msg .= "<b>" . day_name(day_name_fun($entry["value"])) . " " . date("h:i A", strtotime($entry["time"])) . " - (" . $entry["duration"] . " mins)</b>" . ", ";
            $teacher_schedule_whatsapp .= "*" . day_name(day_name_fun($entry["value"])) . " " . date("h:i A", strtotime($entry["time"])) . " - (" . $entry["duration"] . " mins)*" . ", ";
            $teacher_schedule_msg_app .=  day_name(day_name_fun($entry["value"])) . " " . date("h:i A", strtotime($entry["time"])) . " - (" . $entry["duration"] . " mins)" . ", ";

        }
        $teacher_schedule_msg = substr($teacher_schedule_msg, 0, -2);
        $teacher_schedule_whatsapp = substr($teacher_schedule_whatsapp, 0, -2);
        $teacher_schedule_msg_fr = '';
        $teacher_schedule_whatsapp_fr = '';
        foreach ($filteredArray_new as $entry) {
            $teacher_schedule_msg_fr .= "<b>" . day_name_fr($entry["value"]) . " " . date("h:i A", strtotime($entry["time"])) . " - (" . $entry["duration"] . " mins)</b>" . ", ";
            $teacher_schedule_whatsapp_fr .= "*" . day_name_fr($entry["value"]) . " " . date("h:i A", strtotime($entry["time"])) . " - (" . $entry["duration"] . " mins)*" . ", ";
        }
        $teacher_schedule_msg_fr = substr($teacher_schedule_msg_fr, 0, -2);
        $teacher_schedule_whatsapp_fr = substr($teacher_schedule_whatsapp_fr, 0, -2);
        $teacher_schedule_msg_ar = '';
        $teacher_schedule_whatsapp_ar = '';
        foreach ($filteredArray_new as $entry) {
            $time = Carbon::createFromFormat('H:i:s', $entry["time"]);
            $formattedTime = $time->locale('ar')->isoFormat('hh:mm A');

            $teacher_schedule_msg_ar .= "<b>" . day_name_ar($entry["value"]) . " " . $formattedTime . " - (" . $entry["duration"] . " دقيقة)</b>" . ", ";
            //            $teacher_schedule_msg_ar .= "<b>".day_name_ar($entry["value"]) . " " . date("h:i A", strtotime($entry["time"])) . " - (" . $entry["duration"] . " دقيقة)</b>" . ", ";
            $teacher_schedule_whatsapp_ar .= "*" . day_name_ar($entry["value"]) . " " . $formattedTime . " - (" . $entry["duration"] . " دقيقة)*" . ", ";
        }
        $teacher_schedule_msg_ar = substr($teacher_schedule_msg_ar, 0, -2);
        $teacher_schedule_whatsapp_ar = substr($teacher_schedule_whatsapp_ar, 0, -2);

        $studentName = $member_course->family_member->name;
        $studentName_ar = $member_course->family_member->name_ar;
        $teacher_id = $member_course->teacher_id;
        $teacherName = $member_course->teacher->first_name . " " . $member_course->teacher->last_name;
        $teacherName_ar = $member_course->teacher->first_name_ar . " " . $member_course->teacher->l_name_ar;
        $parent_id = $member_course->parent->id;
        $courseName = $member_course->course->name;
        $courseName_ar = $member_course->course->name_ar;
        $sendToGroup = $reciever == 0 ? $member_course->parent->group_id : $member_course->teacher->group_id;
        $sendToPhone = $reciever == 0 ? $member_course->parent->phone : $member_course->teacher->phone;
        $parentName = $member_course->parent->first_name . ' ' . $member_course->parent->last_name;
        $parentName_ar = $member_course->parent->first_name_ar . ' ' . $member_course->parent->l_name_ar;
        $email = $reciever == 0 ? $member_course->parent->email : $member_course->teacher->email;
        $language = $reciever == 0 ? $member_course->parent->lang : $member_course->teacher->lang;
        $send_message_to_student_create_course = 0;
        $send_message_to_student_edit_course = 0;
        $send_message_to_student_status_course = 0;
        $send_message_to_student_end_course = 0;
        $send_message_to_teacher_create_course = 0;
        $send_message_to_teacher_edit_course = 0;

        if (is_null($customMessage)) {
            if ($language == '1') {
                $AppMessage = "Course Update, Your course " . $courseName . " with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been marked as ";
                $whatsappMessage = "*Course Update*\nThe course you are registered \nYour course : *$courseName*\n*" . "Student " . $studentName . "*\n* has been marked as ";
                $emailMessage = "<b>Course Update </b>";
            } elseif ($language == '2') {
                $AppMessage = "تحديث الدورة، تم وضع علامة على دورتك مع " . "الطالب " . $studentName_ar . " بوصفها ";
                $whatsappMessage = "*تحديث الدورة*\nالدورة التي أنت مسجل بها\nدورتك: *$courseName_ar*\n*" . "الطالب " . $studentName_ar . "*\n* تم وضع علامة عليها ";
                $emailMessage = "<b>تحديث الدورة </b>";
            } elseif ($language == '3') {
                $AppMessage = "Mise à jour du cours, Votre cours avec " . "Étudiant " . $studentName . " a été marqué comme ";
                $whatsappMessage = "*Mise à jour du cours*\nLe cours auquel vous êtes inscrit\nVotre cours : *$courseName*\n*" . "Étudiant " . $studentName . "*\n* a été marqué comme ";
                $emailMessage = "<b>Mise à jour du cours </b>";
            }

            if ($status == 0) {
                if ($drop->columnstudent1 && $drop->columnstudent2 && $reciever == 0) {
                    $send_message_to_student_create_course = 1;
                }
                if ($drop->columnteacher1 && $drop->columnteacher2 && $reciever == 1) {
                    $send_message_to_teacher_create_course = 1;
                }
                if ($language == '1') {
                    $AppMessage = "Course Created, Your course with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been created!";
                    $whatsappMessage = "*Course Created*\n Your course  *$courseName* with *" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . "* has been created!\n-----------------------\n*The course schedule :*\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_whatsapp) : str_replace(',', "\n", $teacher_schedule_whatsapp)) . "\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage = "<b>Course Created</b>";
                } elseif ($language == '2') {
                    $AppMessage = "تم انشاء الكورس مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . " بنجاح !";
                    $whatsappMessage = "*تم إنشاء الكورس*\n تم إنشاء الكورس *$courseName_ar* مع *" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . "*!\n-----------------------\n*جدول الكورس:*\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_whatsapp_ar) : str_replace(',', "\n", $teacher_schedule_whatsapp_ar)) . "\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage = "<b>تم انشاء الكورس</b>";
                } elseif ($language == '3') {
                    $AppMessage = "Le cours a été créé avec " . ($reciever == 0 ? "le professeur " . $teacherName : "l'étudiant " . $studentName) . " avec succès !";
                    $whatsappMessage = "*Cours créé *\n Votre cours  *$courseName* avec *" . ($reciever == 0 ? "Professeur " . $teacherName : "Étudiant " . $studentName) . "* a été créé !\n-----------------------\n*Le calendrier du cours :*\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_whatsapp_fr) : str_replace(',', "\n", $teacher_schedule_whatsapp_fr)) . "\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage = "<b>Le cours a été créé</b>";
                }
            } elseif ($status == 1) {
                if ($drop->columnstudent1 && $drop->columnstudent4 && $reciever == 0) {
                    $send_message_to_student_status_course = 1;
                }
                if ($language == '1') {
                    $AppMessage .= "Active";
                    $whatsappMessage .= "*Active*\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage .= "<b>Active</b><br>";
                } elseif ($language == '2') {
                    $AppMessage .= "نشط";
                    $whatsappMessage .= "*نشط*\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage .= "<b>نشط</b><br>";
                } elseif ($language == '3') {
                    $AppMessage .= "Actif";
                    $whatsappMessage .= "*Actif*\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage .= "<b>Actif</b><br>";
                }
            } elseif ($status == 2) {
                if ($drop->columnstudent1 && $drop->columnstudent4 && $reciever == 0) {
                    $send_message_to_student_status_course = 1;
                }
                if ($language == '1') {
                    $AppMessage .= "Active & Unpaid";
                    $whatsappMessage .= "*Active & Unpaid*\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage .= "<b>Active & Unpaid</b><br>";
                } elseif ($language == '2') {
                    $AppMessage .= "نشط وغير مدفوع";
                    $whatsappMessage .= "*نشط وغير مدفوع*\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage .= "<b>نشط وغير مدفوع</b><br>";
                } elseif ($language == '3') {
                    $AppMessage .= "Actif et impayé";
                    $whatsappMessage .= "*Actif et impayé*\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage .= "<b>Actif et impayé</b><br>";
                }
            } elseif ($status == 3) {
                if ($drop->columnstudent1 && $drop->columnstudent4 && $reciever == 0) {
                    $send_message_to_student_status_course = 1;
                }
                if ($language == '1') {

                    $AppMessage .= "Suspended";
                    $whatsappMessage .= "*Suspended*\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage .= "<b>Suspended</b><br>";
                } elseif ($language == '2') {
                    $AppMessage .= "معلق";
                    $whatsappMessage .= "*معلق*\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage .= "<b>معلق</b><br>";
                } elseif ($language == '3') {
                    $AppMessage .= "Suspendu";
                    $whatsappMessage .= "*Suspendu*\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage .= "<b>Suspendu</b><br>";
                }
            } elseif ($status == 4) {
                if ($drop->columnstudent1 && $drop->columnstudent4 && $reciever == 0) {
                    $send_message_to_student_status_course = 1;
                }
                if ($language == '1') {

                    $AppMessage .= "Indebt";
                    $whatsappMessage .= "*Indebt*\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage .= "<b>Indebt</b><br>";
                } elseif ($language == '2') {
                    $AppMessage .= "مدين";
                    $whatsappMessage .= "*مدين*\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage .= "<b>مدين</b><br>";
                } elseif ($language == '3') {
                    $AppMessage .= "Endetté";
                    $whatsappMessage .= "*Endetté*\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage .= "<b>Endetté</b><br>";
                }
            } elseif ($status == 5) {
                if ($drop->columnstudent1 && $drop->columnstudent5 && $reciever == 0) {
                    $send_message_to_student_end_course = 1;
                }
                if ($language == '1') {

                    $AppMessage .= "Completed";
                    $whatsappMessage .= "*Completed*\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage .= "<b>Completed</b><br>";
                } elseif ($language == '2') {
                    $AppMessage .= "مكتمل";
                    $whatsappMessage .= "*مكتمل*\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage .= "<b>مكتمل</b><br>";
                } elseif ($language == '3') {
                    $AppMessage .= "Terminé";
                    $whatsappMessage .= "*Terminé*\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage .= "<b>Terminé</b><br>";
                }
            } elseif ($status == 6) {
                //                $member_course->default_course->teacher_id == $member_course->teacher_id
                if ($drop->columnstudent1 && $drop->columnstudent3 && $reciever == 0) {
                    $send_message_to_student_edit_course = 1;
                }
                if ($drop->columnteacher1 && $drop->columnteacher3 && $reciever == 1) {
                    $send_message_to_teacher_edit_course = 1;
                }
                if ($language == '1') {
                    if ($member_course->default_course->teacher_id == $member_course->teacher_id) {

                        $AppMessage = "Course with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been updated";
                        $whatsappMessage = "*Course Updated:*\n\n Your course : *$courseName* with *" . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . "* has been updated!\n-----------------------\n*The course schedule :*\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_whatsapp) : str_replace(',', "\n", $teacher_schedule_whatsapp)) . "\n\n*" . system_details()->company_name . "* Support team";
                        $emailMessage = ($reciever == 0 ? null : "Assalam Alaikum<br>") . "<b>Course Update</b> with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . "<br>";
                    } else {
                        $AppMessage = "Course with " . ($reciever == 0 ? "Teacher " . $teacherName : "Student " . $studentName) . " has been updated";
                        $whatsappMessage = ($reciever == 0 ? null : "Assalam Alaikum\n") . "*Course Update* with Teacher " . $member_course->default_course->teacher->first_name . " " . $member_course->default_course->teacher->last_name . ".\nTeacher has changed and your new teacher is " . teacher_name($teacher_id) . "\n";
                        $emailMessage = ($reciever == 0 ? null : "Assalam Alaikum<br>") . "*Course Update* with Teacher " . $member_course->default_course->teacher->first_name . " " . $member_course->default_course->teacher->last_name . ".<br>Teacher has changed and your new teacher is " . teacher_name($teacher_id) . "<br>";
                    }
                } elseif ($language == '2') {
                    // Arabic Messages
                    if ($member_course->default_course->teacher_id == $member_course->teacher_id) {
                        $AppMessage = "تم تحديث الكورس مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar);
                        $whatsappMessage = "*تحديث الدورة*\n\n الدورة الخاصة بك  *$courseName_ar* مع *" . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . "* تم تحديثها!\n-----------------------\n*جدول الدورة :*\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_whatsapp_ar) : str_replace(',', "\n", $teacher_schedule_whatsapp_ar)) . "\n\n*" . system_details()->company_name . "* فريق الدعم";
                        $emailMessage = ($reciever == 0 ? null : "وعليكم السلام<br>") . "<b>تحديث الدورة</b> مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar) . "<br>";
                    } else {
                        $AppMessage = "تم تحديث الدورة مع " . ($reciever == 0 ? "المعلم " . $teacherName_ar : "الطالب " . $studentName_ar);
                        $whatsappMessage = ($reciever == 0 ? null : "وعليكم السلام\n") . "*تحديث الدورة* مع المعلم " . $member_course->default_course->teacher->first_name_ar . " " . $member_course->default_course->teacher->l_name_ar . ".\nتم تغيير المعلم ومعلمك الجديد هو " . teacher_name($teacher_id) . "\n";
                        $emailMessage = ($reciever == 0 ? null : "وعليكم السلام<br>") . "*تحديث الدورة* مع المعلم " . $member_course->default_course->teacher->first_name_ar . " " . $member_course->default_course->teacher->l_name_ar . ".<br>تم تغيير المعلم ومعلمك الجديد هو " . teacher_name($teacher_id) . "<br>";
                    }
                } elseif ($language == '3') {
                    if ($member_course->default_course->teacher_id == $member_course->teacher_id) {
                        $AppMessage = "Le cours avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été mis à jour";
                        $whatsappMessage = "*Cours mis à jour :*\n\nVotre cours  *$courseName* avec *" . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . "* a été mis à jour!\n-----------------------\n*Le planning du cours :*\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_whatsapp_fr) : str_replace(',', "\n", $teacher_schedule_whatsapp_fr)) . "\n\n*" . system_details()->company_name . "* Équipe de support";
                        // $emailMessage = ($reciever == 0 ? null : "Assalam Alaikum<br>") . "<b>Mise à jour du cours</b> avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . "<br>";
                    } else {
                        $AppMessage = "Le cours avec " . ($reciever == 0 ? "l'enseignant " . $teacherName : "l'étudiant " . $studentName) . " a été mis à jour";
                        $whatsappMessage = ($reciever == 0 ? null : "Bonjour\n") . "*Mise à jour du cours* avec l'enseignant " . $member_course->default_course->teacher->first_name . " " . $member_course->default_course->teacher->last_name . ".\nLe professeur a changé et votre nouveau professeur est " . teacher_name($teacher_id) . "\n";
                        $emailMessage = ($reciever == 0 ? null : "Assalam Alaikum<br>") . "*Mise à jour du cours* avec l'enseignant " . $member_course->default_course->teacher->first_name . " " . $member_course->default_course->teacher->last_name . ".<br>Le professeur a changé et votre nouveau professeur est " . teacher_name($teacher_id) . "<br>";
                    }
                }
            } elseif ($status == 1) {
                if ($drop->columnstudent1 && $drop->columnstudent4 && $reciever == 0) {
                    $send_message_to_student_status_course = 1;
                }
                if ($language == '1') {
                    $AppMessage .= "Stop";
                    $whatsappMessage .= "*Stop*\n\n*" . system_details()->company_name . "* Support team";
                    $emailMessage .= "<b>Stop</b><br>";
                } elseif ($language == '2') {
                    $AppMessage .= "توقف";
                    $whatsappMessage .= "*توقف*\n\n*" . system_details()->company_name . "* فريق الدعم";
                    $emailMessage .= "<b>توقف</b><br>";
                } elseif ($language == '3') {
                    $AppMessage .= "arrêter";
                    $whatsappMessage .= "*arrêter*\n\n*" . system_details()->company_name . "* Équipe de support";
                    $emailMessage .= "<b>arrêter</b><br>";
                }
            }
            // $whatsappMessage .= "\nThe course schedule (in your local time) is:\n" . ($reciever == 0 ? str_replace(',', "\n", $student_schedule_msg) : str_replace(',', "\n", $teacher_schedule_msg));
            // $emailMessage .= "<br>The course schedule (in your local time) is:<br>" . ($reciever == 0 ? str_replace(',', "<br>", $student_schedule_msg) : str_replace(',', "<br>", $teacher_schedule_msg));
        } else {
            $whatsappMessage = $customMessage;
            $AppMessage = $customMessage;
            $emailMessage = $customMessage;
        }
        if ($language == '1') {
            $emailData = [
                "messageto" => $reciever == 0 ? $parentName : $teacherName,
                "lang" => $language,
                "parentName" => $parentName,
                "studentName" => $studentName,
                "message" => $emailMessage,
                "teacherName" => $teacherName,
                "schedual" => "<br>The course schedule (in your local time) is:<br>" . ($reciever == 0 ? str_replace(',', "<br>", $student_schedule_msg) : str_replace(',', "<br>", $teacher_schedule_msg)),
            ];
        } elseif ($language == '2') {
            $emailData = [
                "messageto" => $reciever == 0 ? $parentName_ar : $teacherName_ar,
                "lang" => $language,
                "parentName" => $parentName_ar,
                "studentName" => $studentName_ar,
                "message" => $emailMessage,
                "teacherName" => $teacherName_ar,
                "schedual" => "<br>جدول الدورة (بتوقيتك المحلي) هو:<br>" . ($reciever == 0 ? str_replace(',', "<br>", $student_schedule_msg_ar) : str_replace(',', "<br>", $teacher_schedule_msg_ar)),

            ];
        } elseif ($language == '3') {
            $emailData = [
                "messageto" => $reciever == 0 ? $parentName : $teacherName,
                "lang" => $language,
                "parentName" => $parentName,
                "studentName" => $studentName,
                "message" => $emailMessage,
                "teacherName" => $teacherName,
                "schedual" => "<br>L'emploi du temps du cours (à votre heure locale) est :<br>" . ($reciever == 0 ? str_replace(',', "<br>", $student_schedule_msg_fr) : str_replace(',', "<br>", $teacher_schedule_msg_fr)),
            ];
        }


        $invoicey = SystemNotify::select($courseupdate, 'appnotifiy')->first();
        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $reciever == 0 ? $parent_id : $teacher_id], ['user_type', $reciever == 0 ? '1' : '2']])->first();
            if (!is_null($fcmToken)) {

                $this->sendNotification("Course notification", $AppMessage, json_decode($fcmToken->token));
            }
            $schedual = ($reciever == 0 ? str_replace(',', "\n", $student_schedule_msg_app) : str_replace(',', "\n", $teacher_schedule_msg_app));

            UserNotifay::create([
                "user_id" => $reciever == 0 ? $parent_id : $teacher_id,
                "user_type" => $reciever == 0 ? 1 : 2,
                "type" => 3,
                "seen" => "0",
                "text" => $AppMessage . "\n" . $schedual,
            ]);
        }

        if ($invoicey[$courseupdate] == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', $reciever == 0 ? 'App\Models\Student' : 'App\Models\Teacher'], [
                'user_id',
                $reciever == 0 ? $parent_id : $teacher_id
            ]])->get();
            foreach ($settingsOFUser as $userSetting) {
                if ($userSetting->key == 'course_updates_by_whatsapp' && $userSetting->value == '1') {
                    // parent want invoice to whatsapp
                    if ($send_message_to_student_status_course || $send_message_to_student_edit_course || $send_message_to_student_end_course || $send_message_to_student_create_course) {
                        $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                    }
                    if ($send_message_to_teacher_create_course || $send_message_to_teacher_edit_course) {
                        $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                    }
                }
                if ($userSetting->key == 'course_updates_by_email' && $userSetting->value == '1') {
                    // parent want invoice to email
                    if ($send_message_to_student_status_course || $send_message_to_student_edit_course || $send_message_to_student_end_course || $send_message_to_student_create_course) {
                        Mail::to($email)->queue(new CourseUpdatesStudents($emailData));
                    }
                    if ($send_message_to_teacher_create_course || $send_message_to_teacher_edit_course) {
                        Mail::to($email)->queue(new CourseUpdatesStudents($emailData));
                    }
                }
            }
        } elseif ($invoicey[$courseupdate] == '2') {
            // system chat
        } elseif ($invoicey[$courseupdate] == '3') {
            // whatsapp
            if ($send_message_to_student_status_course || $send_message_to_student_edit_course || $send_message_to_student_end_course || $send_message_to_student_create_course) {
                $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
            }
            if ($send_message_to_teacher_create_course || $send_message_to_teacher_edit_course) {
                $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
            }
        } elseif ($invoicey[$courseupdate] == '4') {
            if ($send_message_to_teacher_create_course || $send_message_to_teacher_edit_course) {
                Mail::to($email)->queue(new CourseUpdatesStudents($emailData));
            }
            if ($send_message_to_student_status_course || $send_message_to_student_edit_course || $send_message_to_student_end_course || $send_message_to_student_create_course) {
                Mail::to($email)->queue(new CourseUpdatesStudents($emailData));
            }
        }
    }

    // private function getCurrentTimeInTimezone($timezone)
    // {
    //     $local = Carbon::now($timezone);
    //     $local_offset = $local->getOffset() / 3600;
    //     $local->addHours($local_offset);
    //     return $local;
    // }
    ////////////////////// family status //////////////////////
    public function sendFamilyStatusByAllMethods($parent_id, $status, $customMessage = null, $flag = 0)
    {

        // $type must in [0=inactive 1=>active, 2=>active&unpiad, 3=>suspend, 4=>indebt, 5=>complated]
        // $flag [0=>firstcreateonly]
        $parent = Student::find($parent_id);
        $parentName = $parent->first_name . " " . $parent->last_name;
        $parentName_ar = $parent->first_name_ar . " " . $parent->l_name_ar;
        $studentstatus = $parent->status;
        $languge = $parent->lang;
        $email = $parent->email;
        $sendToGroup = $parent->group_id;
        $sendToPhone = $parent->phone;
        $AppMessage = '';
        $whatsappMessage = '';
        $emailMessage = '';
        if (is_null($customMessage)) {
            if ($flag == 0) {
                // waiting
                if ($languge == '1') {
                    $AppMessage = $parentName . " Your Account is Created Successfuly";
                    $whatsappMessage = "*Assalam Alaikum* , \n" . $parentName . " We're delighted to inform you that your account has been successfully created! Congratulations on taking this step toward furthering your knowledge and skills by enrolling in a new course." . "\n\n" . system_details()->company_name . " Support team";
                    $emailMessage = $parentName . " We're delighted to inform you that your account has been successfully created! Congratulations on taking this step toward furthering your knowledge and skills by enrolling in a new course.! ";
                }
                if ($languge == '2') {
                    // Arabic Messages
                    $AppMessage = $parentName_ar . " تم إنشاء حسابك بنجاح";
                    $whatsappMessage = "*السلام عليكم*، \n" . $parentName_ar . " نحن سعداء لإعلامك أن حسابك قد تم إنشاؤه بنجاح! تهانينا على اتخاذ هذه الخطوة نحو تعزيز معرفتك ومهاراتك من خلال التسجيل في دورة جديدة." . "\n\n" . system_details()->company_name . " فريق الدعم";
                    $emailMessage = $parentName_ar . " نحن سعداء لإعلامك أن حسابك قد تم إنشاؤه بنجاح! تهانينا على اتخاذ هذه الخطوة نحو تعزيز معرفتك ومهاراتك من خلال التسجيل في دورة جديدة! ";
                } elseif ($languge == '3') {

                    // French Messages
                    $AppMessage = $parentName . "Votre compte a été créé avec succès";
                    $whatsappMessage = "*Bonjour* , \n" . $parentName . " Nous sommes ravis de vous informer que votre compte a été créé avec succès! Félicitations pour avoir franchi cette étape vers le renforcement de vos connaissances et compétences en vous inscrivant à un nouveau cours." . "\n\n" . system_details()->company_name . " Équipe de support";
                    $emailMessage = $parentName . " Nous sommes ravis de vous informer que votre compte a été créé avec succès! Félicitations pour avoir franchi cette étape vers le renforcement de vos connaissances et compétences en vous inscrivant à un nouveau cours! ";
                }
            } elseif ($status == "Active") {
                // canceled class / cancel request approved
                if ($languge == '1') {
                    $AppMessage = $parentName . " Your Account is Active Successfuly";
                    $whatsappMessage = "*Assalam Alaikum* , \n" . $parentName . " We're delighted to inform you that your account has been successfully created and is now active! Congratulations on taking this step toward furthering your knowledge and skills by enrolling in a new course" . "\n\n" . system_details()->company_name . " Support team";
                    $emailMessage = $parentName . "We're delighted to inform you that your account has been successfully created and is now active! Congratulations on taking this step toward furthering your knowledge and skills by enrolling in a new course ";
                }
                if ($languge == '2') {
                    // Arabic Messages
                    $AppMessage = $parentName_ar . " تم تفعيل حسابك بنجاح";
                    $whatsappMessage = "*السلام عليكم*، \n" . $parentName_ar . " نحن سعداء لإعلامك أن حسابك قد تم إنشاؤه بنجاح وأصبح نشطًا الآن! تهانينا على اتخاذ هذه الخطوة نحو تعزيز معرفتك ومهاراتك من خلال التسجيل في دورة جديدة." . "\n\n" . system_details()->company_name . " فريق الدعم";
                    $emailMessage = $parentName_ar . "نحن سعداء لإعلامك أن حسابك قد تم إنشاؤه بنجاح وأصبح نشطًا الآن! تهانينا على اتخاذ هذه الخطوة نحو تعزيز معرفتك ومهاراتك من خلال التسجيل في دورة جديدة ";
                } elseif ($languge == '3') {

                    // French Messages
                    $AppMessage = $parentName . "Votre compte a été activé avec succès";
                    $whatsappMessage = "*Bonjour* , \n" . $parentName . " Nous sommes ravis de vous informer que votre compte a été créé avec succès et est désormais actif! Félicitations pour avoir franchi cette étape vers le renforcement de vos connaissances et compétences en vous inscrivant à un nouveau cours" . "\n\n" . system_details()->company_name . " Équipe de support";
                    $emailMessage = $parentName . "Nous sommes ravis de vous informer que votre compte a été créé avec succès et est désormais actif! Félicitations pour avoir franchi cette étape vers le renforcement de vos connaissances et compétences en vous inscrivant à un nouveau cours ";
                }
            } elseif ($status == "Deactive") {

                // canceled class / cancel request approved
                if ($languge == '1') {
                    $AppMessage = $parentName . " Your Account has been deactivated.";
                    $whatsappMessage = "*Assalam Alaikum* , \n" . $parentName . "We regret to inform you that your account has been deactivated. If you have any concerns or questions regarding this deactivation, please don't hesitate to contact us. " . "\n\n" . system_details()->company_name . " Support team";
                    $emailMessage = $parentName . "We regret to inform you that your account has been deactivated. If you have any concerns or questions regarding this deactivation, please don't hesitate to contact us.";
                }
                if ($languge == '2') {
                    // Arabic Messages
                    $AppMessage = $parentName_ar . " حسابك اصبح غير نشط .";
                    $whatsappMessage = "*السلام عليكم*، \n" . $parentName_ar . "نأسف لإبلاغكم بأن حسابك قد تم إلغاء تنشيطه. إذا كان لديك أي استفسارات أو أسئلة حول هذا الإلغاء، فلا تتردد في الاتصال بنا. " . "\n\n" . system_details()->company_name . " فريق الدعم";
                    $emailMessage = $parentName_ar . "نأسف لإبلاغكم بأن حسابك قد تم إلغاء تنشيطه. إذا كان لديك أي استفسارات أو أسئلة حول هذا الإلغاء، فلا تتردد في الاتصال بنا.";
                } elseif ($languge == '3') {

                    // French Messages
                    $AppMessage = $parentName . "Votre compte a été désactivé.";
                    $whatsappMessage = "*Bonjour* , \n" . $parentName . "Nous regrettons de vous informer que votre compte a été désactivé. Si vous avez des préoccupations ou des questions concernant cette désactivation, n'hésitez pas à nous contacter." . "\n\n" . system_details()->company_name . " Équipe de support";
                    $emailMessage = $parentName . "Nous regrettons de vous informer que votre compte a été désactivé. Si vous avez des préoccupations ou des questions concernant cette désactivation, n'hésitez pas à nous contacter.";
                }
            } elseif ($status == "Suspended") {
                // canceled class / cancel request approved
                if ($languge == '1') {
                    $AppMessage = $parentName . " Your Account has been Suspended";
                    $whatsappMessage = "*Assalam Alaikum* , \n" . $parentName . " We regret to inform you that your account has been suspended. If you have any concerns or questions regarding this suspension, please don't hesitate to contact us" . "\n\n" . system_details()->company_name . " Support team";
                    $emailMessage = $parentName . "We regret to inform you that your account has been suspended. If you have any concerns or questions regarding this suspension, please don't hesitate to contact us ";
                }
                if ($languge == '2') {
                    // Arabic Messages
                    $AppMessage = $parentName_ar . " تم تعليق حسابك.";
                    $whatsappMessage = "*السلام عليكم*، \n" . $parentName_ar . " نأسف لإبلاغكم بأن حسابك قد تم تعليقه. إذا كان لديك أي استفسارات أو أسئلة حول هذا التعليق، فلا تتردد في الاتصال بنا." . "\n\n" . system_details()->company_name . " فريق الدعم";
                    $emailMessage = $parentName_ar . "نأسف لإبلاغكم بأن حسابك قد تم تعليقه. إذا كان لديك أي استفسارات أو أسئلة حول هذا التعليق، فلا تتردد في الاتصال بنا";
                } elseif ($languge == '3') {

                    // French Messages
                    $AppMessage_fr = $parentName . "Votre compte a été suspendu.";
                    $whatsappMessage_fr = "*Bonjour* , \n" . $parentName . " Nous regrettons de vous informer que votre compte a été suspendu. Si vous avez des préoccupations ou des questions concernant cette suspension, n'hésitez pas à nous contacter." . "\n\n" . system_details()->company_name . " Équipe de support";
                    $emailMessage_fr = $parentName . "Nous regrettons de vous informer que votre compte a été suspendu. Si vous avez des préoccupations ou des questions concernant cette suspension, n'hésitez pas à nous contacter.";
                }
            }
        } else {
            $whatsappMessage = $customMessage;
            $AppMessage = $customMessage;
            $emailMessage = $customMessage;
        }
        if ($languge == '1') {
            $message = [
                "lang" => $languge,
                "parentName" => $parentName,
                "message" => $emailMessage,
            ];
        } elseif ($languge == '2') {
            $message = [
                "lang" => $languge,
                "parentName" => $parentName_ar,
                "message" => $emailMessage,
            ];
        } elseif ($languge == '3') {

            $message = [
                "lang" => $languge,
                "parentName" => $parentName,
                "message" => $emailMessage,
            ];
        }

        $invoicey = SystemNotify::select('family_status', 'appnotifiy')->first();
        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $parent_id], ['user_type', '1']])->first();
            if (!is_null($fcmToken)) {
                $this->sendNotification("Status notification", $AppMessage, json_decode($fcmToken->token), priority: "high");
            }
            UserNotifay::create([
                "user_id" => $parent_id,
                "user_type" => 1,
                "type" => 3,
                "seen" => "0",
                "text" => $AppMessage,
            ]);
        }
        if ($invoicey->family_status == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                'user_id', $parent_id
            ]])->get();
            foreach ($settingsOFUser as $userSetting) {
                if ($userSetting->key == 'family_status_by_whatsapp' && $userSetting->value == '1') {
                    // parent want invoice to whatsapp
                    $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                }
                if ($userSetting->key == 'family_status_by_email' && $userSetting->value == '1') {
                    // parent want invoice to email
                    Mail::to($email)->queue(new FamilyStatus($message));
                    return true;
                }
            }
        } elseif ($invoicey->family_status == '2') {
            // system chat
        } elseif ($invoicey->family_status == '3') {
            // whatsapp
            $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
        } elseif ($invoicey->family_status == '4') {
            // email
            Mail::to($email)->queue(new FamilyStatus($message));
            return true;
        }
    }

    public function sendSAlaryTeacherByAllMethods($teacher_id, $customMessage)
    {
        $teacher = Teacher::find($teacher_id);
        $email = $teacher->email;
        $sendToGroup = $teacher->group_id;
        $sendToPhone = $teacher->phone;
        $whatsappMessage = $customMessage;
        $AppMessage = $customMessage;
        $emailMessage = $customMessage;
        $emailData = [
            "message" => $emailMessage,
        ];
        $invoicey = SystemNotify::select('salaries', 'appnotifiy')->first();

        if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $teacher_id], ['user_type', '1']])->first();
            if (!is_null($fcmToken)) {
                $this->sendNotification("Salary notification", $AppMessage, json_decode($fcmToken->token), priority: "high");
            }
            UserNotifay::create([
                "user_id" => $teacher_id,
                "user_type" => 1,
                "type" => 3,
                "seen" => "0",
                "text" => $AppMessage,
            ]);
        }
        if ($invoicey->salaries == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Teacher'], [
                'user_id', $teacher_id
            ]])->get();
            foreach ($settingsOFUser as $userSetting) {
                if ($userSetting->key == 'salary_by_whatsapp' && $userSetting->value == '1') {
                    // parent want invoice to whatsapp`

                    $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
                }
                if ($userSetting->key == 'salary_by_email' && $userSetting->value == '1') {
                    // parent want invoice to email
                    Mail::to($email)->queue(new SalaryTeacher($emailData));
                    return true;
                }
            }
        } elseif ($invoicey->salaries == '2') {
            // system chat
        } elseif ($invoicey->salaries == '3') {
            // whatsapp
            $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
        } elseif ($invoicey->salaries == '4') {
            // email
            Mail::to($email)->queue(new SalaryTeacher($emailData));
            return true;
        }
    }

    public function sendRecurringAndNonRecurring($email = null, $sendToPhone = null, $sendToGroup = null, $whatsappMessage = null, $emailData = null)
    {

        if ($sendToGroup) {
            // whatsapp
            $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$whatsappMessage");
        }
        if ($email) {
            // email
            Mail::to($email)->queue(new ManagementEmail($emailData));
        }
    }
    public function sendReport($reportData, $filePath)
    {
        $parent =FamilyMembers::with('parent')->where('id',$reportData->family_member_id)->first();
        $sendToPhone =$parent->parent->phone;
        $sendToGroup =$parent->parent->group_id;
        if ($sendToGroup) {
            // whatsapp
            $this->whatsappSender(["$sendToGroup", "$sendToPhone"], "$filePath");
        }
//        if ($email) {
//            // email
//            Mail::to($email)->queue(new ManagementEmail($emailData));
//        }

    }

    public function sendConfirmationInvoicesPaid($invoice, $type)
    {
        $parent = Student::find($invoice);
        $setting = Setting::select('email_info')->first();

        $parent_name = $parent->first_name . " " . $parent->last_name;
        $parent_name_ar = $parent->first_name_ar . " " . $parent->l_name_ar;
        if ($parent->lang == '1') {
            $emailMessage = "The invoice has been paid successfully ";
            $emailData = [
                "parent_name" => $type == 0 ? $parent_name : "Management",
                "message" => $emailMessage,
            ];
        } elseif ($parent->lang == '2') {
            // Arabic Message
            $emailMessage = "تم دفع الفاتورة بنجاح";
            $emailData = [
                "lang" => $parent->lang,
                "parent_name" => $type == 0 ? $parent_name_ar : "الادارة",
                "message" => $emailMessage,
            ];
        } elseif ($parent->lang == '3') {
            // French Message
            $emailMessage = "La facture a été payée avec succès";
            $emailData = [
                "lang" => $parent->lang,
                "parent_name" => $type == 0 ? $parent_name_ar : "Gestion",
                "message" => $emailMessage,
            ];
        }

        if ($type == 0) {
            $email = $parent->email;
        } elseif ($type == 1) {
            $email = $setting->email_info;
        }
        Mail::to($email)->queue(new ConfirmedPaid($emailData));
    }


    // public function sendErrorByAllMethods($teacher_id,$customMessage)
    // {
    //     $teacher = Teacher::find($teacher_id);
    //     $email = $teacher->email;
    //     $sendToGroup = $teacher->group_id ;
    //     $sendToPhone = $teacher->phone;
    //     $whatsappMessage = $customMessage;
    //     $AppMessage = $customMessage;
    //     $emailMessage = $customMessage;
    //     $emailData = [
    //         "message" => $emailMessage,
    //     ];
    //     $invoicey = SystemNotify::select('appnotifiy')->first();
    //     if ($invoicey->appnotifiy == '1') {
    //         // is push notification
    //         # 1=>student {||} 2=>teacher
    //         $fcmToken = fmcToken::select('token')->where([['user_id', $teacher_id ], ['user_type', '1' ]])->first();
    //         if (!is_null($fcmToken)) {
    //             $this->sendNotification("Class notification", $AppMessage, $fcmToken->token);
    //         }
    //         UserNotifay::create([
    //             "user_id" =>  $teacher_id,
    //             "user_type" => 1 ,
    //             "type" => 3,
    //             "seen" => "0",
    //             "text" => $AppMessage,
    //         ]);

    //     }
    //         // email
    //         Mail::to($email)->queue(new SalaryTeacher($emailData));
    //         return true;
    // }
}
