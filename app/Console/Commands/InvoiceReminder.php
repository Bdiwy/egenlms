<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\fmcToken;
use Carbon\CarbonPeriod;
use App\Mail\InvoiceEmail;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use Exception;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Mail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Payment_mode;
use App\Models\Setting;
use App\Models\Student;
use App\Models\SystemNotify;

class InvoiceReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:reminder';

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
        $dateAfterDays = Carbon::parse(system_tz());
        $invoices = Invoice::select('id', 'created_at', 'parent_id', 'reminder_at')->with('parent')
            ->where('status', '0')
            ->get();
        $data = SystemNotify::first();
        $send = new Controller();
        // dd($invoices);
        foreach ($invoices as $invoice) {
//             /////////////////////////


//////////////////////////////
            $invoiceDate = Carbon::parse($invoice->created_at)->addDays(3);
            $reminderDate = is_null($invoice->reminder_at) ? $invoiceDate : Carbon::parse($invoice->reminder_at)->addDays(3);
            // if ($reminderDate <= $dateAfterDays) {
            //    dd( $reminderDate);
            //     // Update reminder_at in the database
            //     DB::table('invoices')
            //         ->where('id', $invoice->id)
            //         ->update(['reminder_at' => Carbon::now(system_tz())]);

                // Send email reminder
                $invoicey = SystemNotify::select('invoicereminder', 'appnotifiy')->first();
                if ($invoicey->invoicereminder != 0 || $invoicey->appnotifiy == 1) {
                    return $send->sendInvoiceNotificationByAllMethods($invoice->parent_id, $invoice->id, type: 1, system_notify: "invoicereminder");
                // }
            }
        }
    }
}
