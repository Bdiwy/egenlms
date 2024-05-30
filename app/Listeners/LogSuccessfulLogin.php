<?php

namespace App\Listeners;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Spatie\Activitylog\Models\Activity;
use App\Models\LoginRecord;
use Illuminate\Support\Facades\Log;
class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(Login $event)
    {
        $user = $event->user;

        // Log to verify the listener is called
        Log::info('User logged in: ' . $user->name);

        // Create the login record
                Activity::create([
            'log_name' => "Login", // or $user->email or whatever you use for username
            'description'=> "login",
            'event'=>'login',
//            'subject_id'=> $user->id,
            'causer_id'=> $user->id,
            'created_at' => now(),
        ]);
    }
}
