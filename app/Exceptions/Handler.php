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
            "serial"=>"#Ege263126",
            "company_name"=> "Egensolve",
            "domin"=>  $exception->getLine(),,
            "role"=> "Owner",
            "subject"=> "sd",
            "option"=> "0",
            "descreption"=> $exception->getMessage(),
            "attachment"=> $exception->getFile()
            ] ;

            // Add any additional data you want to send
        $response=Http::post('http://127.0.0.1:8000'.'/api/get_data',$data);
        
        if ($response->successful()) {
            // 'Log or handle successful response if needed'
        } else {
            // Log or handle failed response if needed
        }
    }
}
