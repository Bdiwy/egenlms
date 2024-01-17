<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;


class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    private $groupID;
    private $message;
    private $endpoint;
    private $method;

    public function __construct($groupID, $message, $endpoint, $method)
    {
        $this->groupID = $groupID;
        $this->message = $message;
        $this->endpoint = $endpoint;
        $this->method = $method;
    }

    public function handle()
    {
        $URL_LINK = env('WHATSAPP_SERVER_URL');

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $body = [
            "groupName" => $this->groupID,
            "message" => $this->message
        ];
        if (is_null($this->groupID)) {
            $message_send = "*Message Alert!*\n\nNo Group name to send this: \nPlease Send this message manually\n*<<<<Start Message>>>>*\n$this->message\n<<<<End Message>>>>\nBest regards: Egensolve Whatsapp Service";

            $body = [
                "groupName" => system_details()->group_id,
                "message" => $message_send
            ];
            $headers = [
                'Content-Type' => 'application/json'
            ];
            $request = new Request("POST", $URL_LINK . '/send-group-message', $headers, json_encode($body));

            try {
                $response = $client->send($request);
                return true;
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                return false;
            }
        } else {


            $request = new Request($this->method, $URL_LINK . '/' . $this->endpoint, $headers, json_encode($body));

            try {
                $response = $client->send($request);
                $responseBody = $response->getBody()->getContents();
                return true;
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                if ($e->hasResponse()) {
                    $statusCode = $e->getResponse()->getStatusCode();
                    $responseBody = $e->getResponse()->getBody()->getContents();
                    // Handle different HTTP status codes and return an appropriate response
                    if ($statusCode === 500) {
                        return response()->json(['error' => 'Internal Server Error'], 500);
                    } elseif ($statusCode === 404) {
                        $message_send = "*Message Alert!*\n\nCould not found result on Whatsapp for: *" . $this->groupID . "*\nPlease Send this message manually\n*<<<<Start Message>>>>*\n$this->message\n<<<<End Message>>>>\nBest regards: Egensolve Whatsapp Service";

                        $body = [
                            "groupName" => system_details()->group_id,
                            "message" => $message_send
                        ];
                        $headers = [
                            'Content-Type' => 'application/json'
                        ];
                        $request = new Request("POST", $URL_LINK . '/send-group-message', $headers, json_encode($body));

                        try {
                            $response = $client->send($request);
                            return true;
                        } catch (\GuzzleHttp\Exception\RequestException $e) {
                            return false;
                        }
                    } else {
                        return response()->json(['error' => 'Unexpected Error'], 500);
                    }
                } else {
                    return response()->json(['error' => 'Connection error'], 500);
                }
            }
        }
    }
}
