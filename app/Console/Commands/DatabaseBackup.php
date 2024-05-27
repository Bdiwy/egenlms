<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Setting;
use App\Mail\BackupEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Spatie\DbDumper\Databases\MySql;
use Spatie\DbDumper\Compressors\GzipCompressor;

class DatabaseBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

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
         $email = Setting::first()->backup_email;

        if (!is_null($email)) {
            $filename = "backup-" . Carbon::now()->format('Y-m-d') . ".gz";

            MySql::create()
                ->setDbName(env('DB_DATABASE'))
                ->setUserName(env('DB_USERNAME'))
                ->setPassword(env('DB_PASSWORD'))
                ->useCompressor(new GzipCompressor())
                ->dumpToFile(public_path("DBbackup/") . $filename);
            Mail::to($email)->queue(new BackupEmail(public_path("DBbackup/") . $filename));
        }
    }
}
