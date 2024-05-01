<?php

namespace App\Exceptions;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

use App\Models\Teacher;
use App\Mail\Devoloper;
use Symfony\Component\HttpFoundation\Response;
class Handler extends ExceptionHandler
{
    use Queueable, SerializesModels;
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];
    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];
    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (\Exception $e) {
            if ($e->getPrevious() instanceof \Illuminate\Session\TokenMismatchException) {
                return redirect()->route('management.login.form');
            };
        });
    }
    public function report($exception)
    {
        $arrdata = [
            'messag' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ];
            // Specify the queue connection using the onConnection method

            if ($this->shouldReport($exception)) {

                // Mail::to('egensolve@gmail.com')->queue(new Devoloper($arrdata));
            }
        parent::report($exception);
    }
}
