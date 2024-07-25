<?php

namespace App\Exceptions;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use App\Models\Setting;
use Throwable;

class Handler extends ExceptionHandler
{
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

    public function report(Throwable $exception)
    {
        if ($this->shouldReport($exception)) {
            $this->sendExceptionToEndpoint($exception);
        }
        parent::report($exception);
    }

    protected function sendExceptionToEndpoint(Throwable $exception)
    {
        $system_details =Setting::first();
        $URL_LINK = env('SUPPORT_LINK');
        $client = new Client();
        $token = csrf_token();
        $body = [
            "_token" => $token,
            "serial" => "#Dynamic_Issuse",
            "company_name" => $system_details->company_name,
            "domin" =>$system_details->domain,
            "role" => "Owner",
            "subject" => $exception->getFile() . "\n Line: " . $exception->getLine(),
            "option" => "2",
            "descreption" => $exception->getMessage(),
            "attachment_urls" => $exception->getFile()
        ];
        $headers = [
            'Content-Type' => 'application/json'
        ];
        if (app()->environment('production')) {
            $request = new GuzzleRequest("POST", $URL_LINK . '/api/get_data', $headers, json_encode($body));
            try {
                $response = $client->send($request);
                $returned = json_decode($response->getBody()->getContents());
                if ($returned->status == 404) {
                    return null;
                }
                return $returned; // Return the response
            } catch (RequestException $e) {
                return null;
            }
        }

    }


}
