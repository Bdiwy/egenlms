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
use Exception;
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
        }])->where([['invoice_day', $today], ['status', 'Active']])->get();

        foreach ($parents as $parent) {
            try {
                DB::beginTransaction();
                if ($parent->member_course->isNotEmpty()) {
                    foreach ($parent->member_course as $course) {
                        //For Every Student
                        $prfix = substr(system_details()->company_name, 0, 2);
                        $serialNumber = $prfix . random_int(10000, 99999);
                        while (Invoice::where('serial', $serialNumber)->exists()) {
                            $serialNumber = $prfix . random_int(10000, 99999);
                        }
                        $invoice = new Invoice();
                        $invoice->serial = $serialNumber;
                        $invoice->price = $course->price;
                        $invoice->additional = 0;
                        $invoice->discount = 0;
                        $invoice->currency = $parent->currency;
                        $invoice->fees = $parent->fees / 100;
                        $invoice->status = 0;
                        $invoice->due_date = date('Y-m-d', time());
                        $invoice->parent_id = $parent->id;
                        $invoice->member_course_id = ["$course->id"];
                        $invoice->save();
                        $course->has_invoice = $invoice->id;
                        $course->save();

                        $price = $course->parent->hour_rate * $course->parent->total_hour;
                        $sendToGroup = $course->parent->group_id;
                        $sendToPhone = $course->parent->group_id;
                        $currency = $course->parent->currency;

                        $parentName = $parent->first_name . ' ' . $parent->last_name;
                        $total_fees = $price * $parent->fees / 100;
                        $feesR = !is_null($total_fees) ? "*Fees:* $total_fees $currency\n" : "";

                        $header = "Payment Reminder";

                        if ($parent->payment_method == 2) {
                            $payment_route = route('student.pay_strip_invoices', base64_encode($invoice->serial));
                        } else {
                            $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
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
                                    return $this->whatsappSender([$sendToGroup, $sendToPhone], "$message", "low");
                                }

                                if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                                    // parent want invoice to email
                                    Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                                    return true;
                                }
                            }
                        } else if ($invoicey->invoice == '2') {
                            // system chat
                        } elseif ($invoicey->invoice == '3') {
                            // whatsapp
                            $this->whatsappSender([$sendToGroup, $sendToPhone], "$message");
                        } elseif ($invoicey->invoice == '4') {
                            // email
                            Mail::to($parentEmail)->queue(new InvoiceEmail($emailData));
                            return true;
                        }
                    }
                }
                DB::commit();
            } catch (Exception $e) {
                DB::rollback();
                // save exception
            }
        }
    }
}
