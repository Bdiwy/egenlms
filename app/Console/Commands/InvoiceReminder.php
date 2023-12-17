<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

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

        $invoices = Invoice::select('id', 'created_at', 'reminder_at')
            ->where('status', '0')
            ->get();

        foreach ($invoices as $invoice) {
            $invoiceDate = Carbon::parse($invoice->created_at)->addDays(3);
            $reminderDate = is_null($invoice->reminder_at) ? $invoiceDate : Carbon::parse($invoice->reminder_at)->addDays(3);

            if ($reminderDate <= $dateAfterDays) {
                // Update reminder_at in the database
                DB::table('invoices')
                    ->where('id', $invoice->id)
                    ->update(['reminder_at' => Carbon::now(system_tz())]);

                // Send email reminder
                $this->sendReminderEmail($invoice->customer_email);
            }
        }
    }
}
