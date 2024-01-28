<?php

namespace App\Console\Commands;

use App\Models\fmcToken;
use App\Mail\InvoiceEmail;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
use Illuminate\Console\Command;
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

        $courses = MemberCourse::with('parent')->whereHas('parent', function ($query) use ($today) {
            $query->where('invoice_day', $today);
        })->get();

        foreach ($courses as $course) {
            $price = $course->parent->hour_rate * $course->total_hours;
            $currency = $course->parent->currency;

            $sendToGroup = $course->parent->group_id;
            $currency = $course->parent->currency;

            $parentName = $course->parent->first_name . ' ' . $course->parent->last_name;
            $total_fees =  $price * $course->parent->fees;
            $feesR = !is_null($total_fees) ? "*Fees:* $total_fees $currency\n" : "";

            $header = "Payment Reminder";

            // if ($course->parent->payment_method == 2) {
            //     $payment_route = route('student.pay_strip_invoices', base64_encode($invoice->serial));
            // } else {
            //     $payment_route = route('student.pay_invoices', base64_encode($invoice->serial));
            // }

            $message =
                "*$header*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $price $currency\n$feesR" . "*Total:* " . $price + $total_fees . " $currency\n" . "\n\n" . system_details()->company_name . " Support team";
            $parentEmail = $course->parent->email;
            $emailData = [
                "title" => 'Invoice Payment Request',
                "link" => null,
                "parent_name" => $course->parent->first_name . ' ' . $course->parent->last_name,
                "persinta" => $total_fees,
                "price" => $price . " " . $currency,
                "feesR" => !is_null($total_fees) ? "$total_fees $currency\n" : "",
                "additional" => null,
                "total" => $price + $total_fees . " " . $currency,
                "dueDate" => null,
            ];

            $invoicey = SystemNotify::select('invoice', 'appnotifiy')->first();
            if ($invoicey->appnotifiy == '1') {
                // is push notification
                # 1=>student {||} 2=>teacher
                $fcmToken = fmcToken::select('token')->where([['user_id', $course->parent], ['user_type', '1']])->first();
                if (!is_null($fcmToken)) {
                    $this->sendNotification("Invoice", "Unpaid Invoice", $fcmToken->token);
                }
                UserNotifay::create([
                    "user_id" => $course->parent->id,
                    "user_type" => 1,
                    "type" => 1,
                    "seen" => "0",
                    "text" => null,
                ]);
            }

            if ($invoicey->invoice == '1') {
                // as parent profile
                $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'], [
                    'user_id',
                    $course->parent->id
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
    }
}
