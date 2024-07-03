<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

use Illuminate\Support\Facades\Http;

use App\Models\Teacher;
use App\Mail\Devoloper;
use Symfony\Component\HttpFoundation\Response;

class Handler extends ExceptionHandler
{
    use Queueable, SerializesModels;

    protected $levels = [
        //
    ];
    protected $dontReport = [
        //
    ];
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register()
    {
        $this->renderable(function (Exception $e) {
            if ($e->getPrevious() instanceof TokenMismatchException) {
                return redirect()->route('management.login.form');
            }
        });
    }

    public function report($exception)
    {
        if ($this->shouldReport($exception)) {
            $this->sendExceptionToEndpoint($exception);
        }
        parent::report($exception);
    }

    protected function sendExceptionToEndpoint(Throwable $exception)
    {
        $token = csrf_token();

        $data = [
            "_token" => $token,
            "serial" => "#Dynamic_Issuse",
            "company_name" => env('APP_NAME'),
            "domin" => $exception->getLine(),
            "role" => "Owner",
            "subject" => $exception->getFile(),
            "option" => "2",
            "descreption" => $exception->getMessage(),
            "attachment_urls" => $exception->getFile()
        ];
        if(env('APP_ENV')=="production"){
            Http::post(env('SUPPORT_LINK') . '/api/get_data', $data);
        }
    }
}
