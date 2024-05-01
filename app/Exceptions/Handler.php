<?php

// namespace App\Exceptions;

// use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
// use Illuminate\Support\Facades\Http;
// use Throwable;

// class Handler extends ExceptionHandler
// {
//     public function register()
//     {
//         $this->reportable(function (Throwable $e) {
//             $this->sendExceptionToEndpoint($e);
//         });
//     }

//     /**
//      * Send the exception data to the specified endpoint.
//      *
//      * @param \Throwable $exception
//      * @return void
//      */
//     protected function sendExceptionToEndpoint(Throwable $exception)
//     {
//         $token = csrf_token() ;

//         $data = [
//             "_token"=> $token,
//             "serial"=>"#Dynamic_Issuse",
//             "company_name"=> "Egensolve_System",
//             "domin"=>  $exception->getLine(),
//             "role"=> "Owner",
//             "subject"=> $exception->getFile(),
//             "option"=> "0",
//             "descreption"=> $exception->getMessage(),
//             "attachment"=> $exception->getFile()
//             ] ;
//         Http::post(env('SUPPORT_LINK').'/api/get_data',$data);
//     }
// }
namespace App\Exceptions;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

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

        // $this->reportable(function (Throwable $e) {
        //                 $this->sendExceptionToEndpoint($e);
        //             });
    }
    public function report($exception)
    {
        $arrdata = [
            'messag' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ];
            if ($this->shouldReport($exception)) {
                $this->sendExceptionToEndpoint($exception);
            }


        
        parent::report($exception);
    }
    protected function sendExceptionToEndpoint(Throwable $exception)
    {    
        $token = csrf_token() ;
    
        $data = [
            "_token"=> $token,
            "serial"=>"#Dynamic_Issuse",
            "company_name"=> "Egensolve_System",
            "domin"=>  $exception->getLine(),
            "role"=> "Owner",
            "subject"=> $exception->getFile(),
            "option"=> "0",
            "descreption"=> $exception->getMessage(),
            "attachment"=> $exception->getFile()
            ] ;
        Http::post(env('LOCAL_LINK').'/api/get_data',$data);
    }   
}    