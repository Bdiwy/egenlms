<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Http;
use Throwable;

class Handler extends ExceptionHandler
{
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            $this->sendExceptionToEndpoint($e);
        });
    }

    /**
     * Send the exception data to the specified endpoint.
     *
     * @param \Throwable $exception
     * @return void
     */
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
        Http::post(env('SUPPORT_LINK').'/api/get_data',$data);
    }
}
