<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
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
            $query->whereIn('status', ['0', '1', '2'])
                ->where('has_invoice', 0);
        }])->where([
            ['invoice_day', $today],
            ['status', 'Active']
        ])->get();

        $controller = new Controller;
        foreach ($parents as $parent) {
            try {
                DB::beginTransaction();
                if ($parent->member_course->isNotEmpty()) {
                    //For Every Student
                    $listofid =[];
                    foreach ($parent->member_course as $member_course) {
                        $listofid [] = $member_course->id;
                    }
                    $prfix = substr(system_details()->company_name, 0, 2);
                    $serialNumber = $prfix . random_int(10000, 99999);
                    while (Invoice::where('serial', $serialNumber)->exists()) {
                        $serialNumber = $prfix . random_int(10000, 99999);
                    }
                    $invoice = new Invoice();
                    $invoice->serial = $serialNumber;
                    $invoice->price = $parent->hour_rate * $parent->total_hour;
                    $invoice->additional = 0;
                    $invoice->discount = 0;
                    $invoice->currency = $parent->currency;
                    $invoice->fees = $parent->fees / 100;
                    $invoice->status = 0;
                    $invoice->due_date = date('Y-m-d', time());
                    $invoice->parent_id = $parent->id;
                    $invoice->member_course_id = $listofid;
                    $invoice->save();
                    foreach ($parent->member_course as $member_course) {
                        $member_course->update(['has_invoice' => $invoice->id]);
                    }
                    $controller->sendInvoiceNotificationByAllMethods($parent->id, $invoice->id);

                }
                DB::commit();
            } catch (Exception $e) {
                DB::rollback();
                // save exception
            }
        }
    }
}
