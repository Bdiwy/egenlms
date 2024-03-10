<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;

class OnmeetingController extends Controller
{
    private $api_key;
    private $api_secret;
    public $token;
    public $url;
    public $email;
    public $password;
    public $room_id;
    public $record_video_url;
    public $record_videoLinks;
    public $record_start;
    public $zoom_meeting_id;
    public $tutor_url;
    public $student_url;
    public $meeting_no;
    public $room_code;
    public $sessionDetails;


    public function __construct($sessionDetails)
    {
        $this->url = "https://onmeeting.co/v2";
        $this->email = env('onMeetingUserEmail');
        $this->password = env('onMeetungUserPassword');
        $this->token = "";
        $this->sessionDetails = $sessionDetails;
    }
    function get_empty_room()
    {
        $path = "/user/rooms";
        $CUSTOMREQUEST = 'GET';
        $body = [];
        if (empty($this->token)) {
            $this->getToken();
        }
        $res = $this->curlREQUEST($path, $CUSTOMREQUEST, $body, $this->token);
        if ($res['status']) {
            $rooms = $res["results"]['data'];
            foreach ($rooms as $room) {
                $dd = $room['lock_time'];
                if (is_null($dd)) {
                    $diffInMinutes = '17';
                } else {
                    $datetime = Carbon::parse($dd);
                    $now = Carbon::now();
                    $diffInMinutes = $datetime->diffInMinutes($now);
                }

                if ($room['active'] == 1 && $room['type'] == "y" && ($room['status'] == 0 || ($room['status'] == 2 && $diffInMinutes > '16'))) {
                    // > (0 not-started , 2 waiting , 1 running)
                    return $this->room_code = $room['room_code'];
                }
            }
            foreach ($rooms as $room) {
                $dd = $room['lock_time'];
                if (is_null($dd)) {
                    $diffInMinutes = '17';
                } else {
                    $datetime = Carbon::parse($dd);
                    $now = Carbon::now();
                    $diffInMinutes = $datetime->diffInMinutes($now);
                }
                if ($room['active'] == 1 && $room['type'] == "m" && ($room['status'] == 0 || ($room['status'] == 2 && $diffInMinutes > '16'))) {
                    // > (0 not-started , 2 waiting , 1 running)
                    return $this->room_code = $room['room_code'];
                }
            }
            foreach ($rooms as $room) {
                $dd = $room['lock_time'];
                if (is_null($dd)) {
                    $diffInMinutes = '17';
                } else {
                    $datetime = Carbon::parse($dd);
                    $now = Carbon::now();
                    $diffInMinutes = $datetime->diffInMinutes($now);
                }
                if ($room['active'] == 1 && $room['type'] == "d" && ($room['status'] == 0 || ($room['status'] == 2 && $diffInMinutes > '16'))) {
                    // > (0 not-started , 2 waiting , 1 running)
                    return $this->room_code = $room['room_code'];
                }
            }
        }
    }
    function create_meeting()
    {
        $path = "/meeting/";
        $CUSTOMREQUEST = 'POST';
        if (empty($this->token)) {
            $this->getToken();
        }
        $lessonData = MemberCourseDetails::find($this->sessionDetails);

        $body = [
            "topic" => teacher_name($lessonData->teacher_id) . "' room #" . $this->sessionDetails,
            //  should be string and unique
            "room_code" => $this->get_empty_room(),
            //should be string
            "join_before_host" => true,
            //join participants before host ( default : false )
            "recording" => true,
            //enable auto recording (default : false )
            "alert" => true, //enable alert when new participant join ( default : false )
        ];
        $data = $this->curlREQUEST($path, $CUSTOMREQUEST, $body, $this->token);
        if ($data["status"]) {
            $data = $data["results"]['data'];
            $this->meeting_no = $data['meeting_no'];
            $res = $this->getMeetingURL();
            return $res;
        } else {
            if ($data['errorCode'] == 1458) {
                $this->getMeetingNoFromDadabase();
                $res = $this->getMeetingURL();
                return $res;
            }
        }
        return false;
    }

    function getMeetingNoFromDadabase()
    {
        $lessonData = MemberCourseDetails::find($this->sessionDetails);

        if ($lessonData) {
            $this->meeting_no = $lessonData->meeting_no;
            return true;
        }
        return false;
    }

    function getMeetingURL()
    {
        $path = "/meeting" . "/" . $this->meeting_no;
        $CUSTOMREQUEST = 'GET';
        $body = [];
        if (empty($this->token)) {
            $this->getToken();
        }
        $data = $this->curlREQUEST($path, $CUSTOMREQUEST, $body, $this->token);


        if ($data["status"]) {
            $data = $data["results"]['data'];

            $this->tutor_url = $data['start_url'];
            $this->student_url = $data['join_url'];

            $updateLesson = MemberCourseDetails::find($this->sessionDetails)->update([
                'meeting_no' => $this->meeting_no,
                'room_code' => $this->room_code,
                'teacher_url' => $this->tutor_url,
                'student_url' => $this->student_url,

            ]);
            if ($updateLesson) {
                return true;
                // return $data;
            } else {
                return "false";
            }
        }
    }
    function getMeetingRecordings()
    {
        $path = "/meeting" . "/" . $this->meeting_no . "/recordings";
        $CUSTOMREQUEST = 'GET';
        $body = [];
        if (empty($this->token)) {
            $this->getToken();
        }
        $data = $this->curlREQUEST($path, $CUSTOMREQUEST, $body, $this->token);
        $this->record_videoLinks = array();
        if ($data["status"]) {
            $data = $data["results"]['data'];

            foreach ($data as $row) {
                $this->record_video_url = $row['share_url'];
                $this->record_videoLinks .= $this->record_video_url . ',';
            }
            $updateRecordes = MemberCourseDetails::find($this->sessionDetails)->update([
                'session_records' => $this->record_videoLinks,
            ]);
            if ($updateRecordes) {
                return true;
            }
        } else {
            return false;
        }
    }

    function getToken()
    {

        $path = "/user/api-keys";
        $CUSTOMREQUEST = 'POST';
        $body =
            array("email" => $this->email, "password" => $this->password);

        $data = $this->curlREQUEST($path, $CUSTOMREQUEST, $body, $this->token);

        if ($data["status"]) {
            $data = $data["results"]['data'];
            $this->api_key = $data['api_key'];
            $this->api_secret = $data['api_secret'];
            $path = "/auth/token";
            $CUSTOMREQUEST = 'POST';
            $body = array("api_key" => $this->api_key, "api_secret" => $this->api_secret);

            $data = $this->curlREQUEST($path, $CUSTOMREQUEST, $body, $this->token);


            if ($data["status"]) {
                $data = $data["results"]['data'];
                $this->token = $data['token'];
            } else {
                echo print_r($data);
            }
        } else {
            echo print_r($data);
        }
    }
    public function curlREQUEST($path, $CUSTOMREQUEST = 'POST', $body = [], $token = '')
    {
        $curl = curl_init();
        $body = json_encode($body, true);
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $this->url . $path,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $CUSTOMREQUEST,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'Authorization: Bearer ' . $token
                ),
            )
        );

        $response = curl_exec($curl);

        curl_close($curl);
        $data = json_decode($response, true);
        return $data;
    }
}
