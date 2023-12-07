<?php

namespace App\Http\Controllers;

use DateTimeZone;
use GuzzleHttp\Client;
use Nette\Utils\DateTime;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Kutia\Larafirebase\Facades\Larafirebase;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    

    public function sendNotification($title,$body,$deviceTokens)
    {
        return Larafirebase::withTitle($title)
            ->withBody($body)
            // ->withImage('https://firebase.google.com/images/social.png')
            // ->withIcon(system_details()->logo)
            // ->withSound('default')
            // ->withClickAction('https://www.google.com')
            // ->withPriority('high')
            // ->withAdditionalData([
            //     'color' => '#rrggbb',
            //     'badge' => 0,
            // ])
            ->sendNotification($deviceTokens);

        // Or
        // return Larafirebase::fromArray(['title' => 'Test Title', 'body' => 'Test body'])->sendNotification($this->deviceTokens);
    }

    public function isServerRunning()
    {
        $host = 'localhost';
        $port = 3000;

        $timeout = 1; // seconds

        $fp = @fsockopen($host, $port, $errno, $errstr, $timeout);

        if ($fp) {
            fclose($fp);
            return true; // Server is reachable
        } else {
            return false; // Server is not reachable
        }
    }

    public function whatsappSender($endpoint, $method, $groupID, $message)
    {

        // if (!$this->isServerRunning()) {
        //     // Server is not running, handle accordingly
        //     return "505";
        // }

        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $body = [
            "groupName" => $groupID,
            "message" => $message
        ];

        $request = new Request($method, $URL_LINK . '/' . $endpoint, $headers, json_encode($body));

        try {
            $response = $client->send($request);
            $responseBody = $response->getBody()->getContents();
            // return $responseBody;
            return true;
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // Handle request exception, e.g., log the error or return an error response
            // return false;
            // return 'Request Exception: ' . $e->getMessage();
            if ($e->hasResponse()) {
                $statusCode = $e->getResponse()->getStatusCode();
                $responseBody = $e->getResponse()->getBody()->getContents();
                // Handle different HTTP status codes and return an appropriate response
                if ($statusCode === 500) {
                    return response()->json(
                        ['error' => 'Internal Server Error'],
                        500
                    );
                } elseif ($statusCode === 404) {
                    return "404";
                } else {
                    return response()->json(['error' => 'Unexpected Error'], 500);
                }
            } else {
                // No response received (connection refused, timeout, etc.)
                return response()->json(['error' => 'Connection error'], 500);
            }
        }
    }

    public function whatsappSenderManagement($endpoint, $method, $groupID, $message)
    {

        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $message_send = "*Message Alert!*\n\nCould not found result on Whatsapp for: *$groupID*\nPlease Send this message manually\n*<<<<Start Message>>>>*\n$message\n<<<<End Message>>>>\nBest regards: Egensolve Whatsapp Service";
    

        $body = [
            "groupName" => system_details()->group_id,
            "message" => $message_send
        ];

        $request = new Request($method, $URL_LINK . '/' . $endpoint, $headers, json_encode($body));

        try {
            $response = $client->send($request);
            $responseBody = $response->getBody()->getContents();
            // return $responseBody;
            return true;
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // Handle request exception, e.g., log the error or return an error response
            return false;
            // return 'Request Exception: ' . $e->getMessage();
        }
    }

    # --------------------uploadFiles------------------
    public function uploadFile($file, $path)
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs($path, $fileName, 'public');
        return $path . '/' . $fileName;
    }

    # --------------------successResponse------------------
    public function successResponse($data, $message = NULL)
    {
        $response = array(
            'status'  => TRUE,
            'message' => $message,
            'data'    => $data
        );
        return response()->json($response, 200);
    }

    #------------------ format error----------------
    public function formatErrors($errors)
    {
        $stringError = "";
        for ($i = 0; $i < count($errors->all()); $i++) {
            $stringError = $stringError . $errors->all()[$i];
            if ($i != count($errors->all()) - 1) {
                $stringError = $stringError . '\n';
            }
        }
        return $stringError;
    }

    # --------------------errorResponse------------------
    public function errorResponse($errors, $data = NULL)
    {
        $response = array(
            'status'  => FALSE,
            'message' => $errors,
            'data'    => $data
        );
        return response()->json($response);
    }

    # --------------------convert string to UTC time zone------------------
    function convertTimeToUTCzone($str, $userTimezone, $format = 'Y-m-d H:i')
    {

        $new_str = new DateTime($str, new DateTimeZone($userTimezone));
        $new_str->setTimeZone(new DateTimeZone('UTC'));
        return $new_str->format($format);
    }
}
