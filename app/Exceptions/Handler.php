<?php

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
    }
    public function report($exception)
    {
        $arrdata = [
            'messag' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ];
            // Specify the queue connection using the onConnection method
            $token = csrf_token();

            if ($this->shouldReport($exception)) {
                // $data[]=new Devoloper($arrdata);
                $data = [ 
                "_token"=> $token,
                "serial"=>"#Ege263126",
                "company_name"=> "Egensolve",
                "domin"=> "127.0.0.1:8000",
                "role"=> "Owner",
                "subject"=> "Dynamic issues",
                "option"=> "1",
                "descreption"=> $arrdata,
                "attachment"=>['sssss']
                ];
                
                $response=Http::post(env('SUPPORT_LINK').'/api/get_data',$data);
                // if ($response['status'] == 1) {
                //     session()->flash('success', "Data sent successfully");
                //     return redirect()->route('management.supports.index');
                // } else {
                //     session()->flash('danger', "Error adding data");
                //     return redirect()->route('management.supports.index');
                // }
                // return $response;
            }
        parent::report($exception);
    }
}
