<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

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
        $invoices = Invoice::select('id', 'created_at', 'parent_id', 'reminder_at')
            ->with('parent')
            ->where(['status', '0'], ['belong_to', null])
            ->whereHas('parent', function ($query) use ($today) {
                $query->whereDate('invoice_day', $today);
            })
            ->get();
    }
}
