<?php

namespace App\Http\Controllers\API\Teacher;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use App\Models\UserNotifay;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Cancel_request;
use App\Models\Whatsapp_sender;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTAuth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use App\Http\Resources\Teacher\MemberCourseResource;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use App\Http\Resources\Teacher\MemberCourseDetailsResource;

class HomeController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('auth:teacher-api');
    }


    public function homePage(Request $request)
    {

        $teacher = Auth::guard('teacher-api')->user();

        $validation = Validator::make($request->all(), [
            'from' => 'required|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        if ($teacher->member_course_datails) {

            if (is_null($request->to)) {
                $today = Carbon::parse($request->from)->format('Y-m-d');

                // $member_courses = MemberCourseDetails::
                // where('teacher_id', $teacher->id)
                // ->whereDate('teacher_date', $today)
                // ->get();
                $member_courses = $teacher->member_course_datails()
                    ->whereDate('teacher_date', $today)
                    ->whereIn('class_status', ['1', '2'])
                    ->get();
            } else {
                $from = Carbon::parse($request->from)->format('Y-m-d');
                $to = Carbon::parse($request->to)->format('Y-m-d');

                $member_courses = $teacher->member_course_datails()
                    ->whereDate('teacher_date', '>=', $from)
                    ->whereDate('teacher_date', '<=', $to)
                    ->whereIn('class_status', ['1', '2'])
                    ->get();
            }

            $member_courses = MemberCourseDetailsResource::collection($member_courses);
        } else {
            $member_courses = null;
        }

        $data = array('courses' => $member_courses);
        // return $this->sendResponse($request, 200);
        // return $this->sendResponse($data, 200);
        return response()->json([
            "status" => 200,
            "data" => $data
        ]);
    }

    public function save_token(Request $request)
    {
        $teacher = Auth::guard('teacher-api')->user();
        $id = $teacher->id;
        $validation = Validator::make($request->all(), [

            'token' => 'required|string',

        ]);

        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }
        $data = fmcToken::updateOrCreate(
            [
                "user_id" => $id,
                "user_type" => '2' # 1=>student {||} 2=>teacher
            ],
            [
                "token" => $request->token
            ]
        );

        if ($data) {
            return response()->json([
                'msg' => 'Successfully added',
                'status' => 1
            ]);
        } else {
            return response()->json([
                'msg' => 'Error try again later',
                'status' => 0
            ]);
        }
    }

    // TimeTable Page
    public function TimeTablePage(Request $request)
    {

        $teacher = Auth::guard('teacher-api')->user();
        $arry_of_days = collect(['Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null]);
        $arry = array('Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null);
        // return $arry_of_days;
        // return $teacher->member_courses;
        if ($teacher->member_courses) {
            $member_courses = $teacher->member_courses;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            // return $arry_of_day;
                            if ($sched->value == $arry_of_day) {
                                $timeParts = explode(':', $sched->time);
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                                $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));
                                $formattedTime = $convertedTime->format('h:i A');
                                $new_data = array(
                                    'course_name' => $member_course->course->name,
                                    'student_name' => student_name($member_course->family_member_id),
                                    'class_time' => $formattedTime,
                                    'class_duration' => $sched->duration,
                                );
                                $arry[$arry_of_day][] = $new_data;
                                // $arry[$arry_of_day]['data']['ourse_name'] = $member_course->course->name;
                            } else {
                            }
                        }
                    }
                }
            }
            $member_courses = $arry;

            // $member_courses = MemberCourseResource::collection($member_courses);

        } else {
            $member_courses = null;
        }
        // return $arry;
        $member_courses = array_filter($member_courses, function ($value) {
            return $value !== null;
        });

        $data = array('courses' => $member_courses);
        return $this->sendResponse($data, 200);
    }


    public function cancelRequest(Request $request)
    {
        $user = Auth::guard('teacher-api')->user();
        $id = $user->id;
        $timezone = $user->timezone;
        if ($request->type == '1') {
            // is makup
            $validation = Validator::make($request->all(), [
                'type' => 'required|in:1,2',
                'class_id' => 'required|numeric',
            ]);
            if ($validation->fails()) {
                $data = array('errors' => $validation->errors());
                return response()->json($data, 422);
            }
            $session = MemberCourseDetails::select('type', 'parent_id')->find($request->class_id);
            if ($session->type == "2") {
                return response()->json([
                    'msg'   => "Can't makeup for Trial session ",
                    'status' => 0
                ]);
            }
            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $id,
                'to_user' => $session->parent_id,
                'status' => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                // 'date' => $date,
                // 'time' => $time,
                'timezone' => $timezone,
                "user_type" => '2', # 1-> student # 2-> teacher

            ]);
            if ($data) {
                return response()->json([
                    'msg' => 'Sent request successfully, You still have to be in the class on time until you receive a response from Admin',
                    'status' => 1
                ]);
            } else {
                return response()->json([
                    'msg' => 'Something is error, try again',
                    'status' => 0
                ]);
            }
        }
        if ($request->type == '2') {
            // is reschedual

            $validation = Validator::make($request->all(), [
                'type' => 'required|in:1,2',
                'class_id' => 'required|numeric',
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required|date_format:H:i',
            ]);
            $date = Carbon::parse($request->date)->format('Y-m-d');
            $time = Carbon::parse($request->time)->format('H:i');
            if ($validation->fails()) {
                return response()->json($validation->errors(), 422);
            }


            $class_duration = MemberCourseDetails::select('parent_id', 'duration')->find($request->class_id);

            $teacher_time = Carbon::parse("$date $time");
            $duration = $class_duration->duration;

            $checkTeacher = checkAvailablitiyTeacher($id, $teacher_time, $duration);

            if (!$checkTeacher[0]) {
                return response()->json([
                    'msg' => 'You have another session in this time',
                    'status' => 0
                ], 200);
            }
            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $id,
                'to_user' => $class_duration->parent_id,
                'status' => '0',
                "type" => '2', # 2->is reschedual ## 1-> makup
                'date' => $date,
                'time' => $time,
                'timezone' => $timezone,
                "user_type" => '2', # 1-> student # 2-> teacher

            ]);
            if ($data) {
                return response()->json([
                    'msg' => 'Sent request successfully, You still have to be in the class on time until you receive a response from Admin',
                    'status' => 1
                ]);
            } else {
                return response()->json([
                    'msg' => 'Something is error, try again',
                    'status' => 0
                ]);
            }
        }

        return response()->json([
            'msg' => 'No data sent',
            'status' => 0
        ]);
    }

    public function get_request_cancel(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }


        // $requesty_classes = Cancel_request::where([['user_id', $request->user_id], ['user_type', '1']])->get();

        $id = $request->user_id;
        $requesty_classes = Cancel_request::where(function ($query) use ($id) {
            $query->where('user_id', '=', $id)
                ->orWhere('to_user', '=', $id);
        })->orderBy('status')->get();

        $data = [];
        foreach ($requesty_classes as $reqy) {
            $sessionK = MemberCourseDetails::select('teacher_id', 'student_id')->find($reqy->class_id);

            if ($reqy->type == '2') {
                // teacher is send his timezone set
                # 1->Stusent || 2->Teacher
                $date = $reqy->date;
                $time = $reqy->time;
            } else {
                // timezone exist belong to student
                $dateold = $reqy->date;
                $timeold = $reqy->time;

                $londonDateTime = Carbon::parse("$dateold $timeold", "$reqy->timezone");

                $cairoDateTime = $londonDateTime->setTimezone(teacher_tz($id));

                $date = date('Y-m-d', strtotime($cairoDateTime));
                $time = date('H:i A', strtotime($cairoDateTime));
            }

            $dde = [
                "id" => $reqy->id,
                "user_id" => $reqy->user_id,
                "user_type" => $reqy->user_type,
                "type" => $reqy->type,
                "status" => $reqy->status,
                "sessionDate" => $date,
                "sessionTime" => $time,
                "date" => $reqy->updated_at->diffForHumans(),
                "student_name" => student_name($sessionK->student_id),
                "teacher_name" => teacher_name($sessionK->teacher_id),
                "message" => $reqy->message,
                "seen" => $reqy->seen,

            ];
            array_push($data, $dde);
        }
        return response()->json([
            'msg' => $data,
            'status' => 1
        ]);
    }

    public function set_request_seen(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        $requesty_classes = Cancel_request::find($request->id)->update(['seen' => '1']);

        if ($requesty_classes) {
            return response()->json([
                'msg' => "Successfully",
                'status' => 1
            ]);
        } else {

            return response()->json([
                'msg' => "Error, try again",
                'status' => 0
            ]);
        }
    }

    public function UserNotifay()
    {
        $user = Auth::guard('student-api')->user();
        $id = $user->id;
        $data = UserNotifay::where([['user_id', $id], ['user_type', '2']])->get();
        foreach ($data as $reqy) {
            if ($reqy->type == "2") {
                // is reminder
                $dde = [
                    "title" => "Reminder",
                    "body"  => $reqy->text,
                    "action"  => null,
                    "date"  => $reqy->created_at->diffForHumans(),
                    "seen"  => $reqy->seen
                ];
            }

            if ($reqy->type == "3") {
                // is class update
                $dde = [
                    "title" => "Session Update",
                    "body"  => $reqy->text,
                    "action"  => null,
                    "date"  => $reqy->created_at->diffForHumans(),
                    "seen"  => $reqy->seen
                ];
            }
            array_push($data, $dde);
        }

        return response()->json([
            'msg' => $data,
            'status' => 1
        ]);
    }


    public function set_enter_class(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'class_id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        $this->sendClassUpdateByAllMethods($request->class_id, "1", null, null, null, 0);  // student

        $today = Carbon::parse(now(system_tz()))->format('Y-m-d h:i');

        $session = MemberCourseDetails::find($request->class_id);
        $total_course__sessions = MemberCourseDetails::where('member_course_id', $session->member_course_id)->orderBy('student_date', 'ASC')->get();
        $last_session = $total_course__sessions->last();
        if ($last_session->id == $request->class_id) {
            $this->renew_course($request->class_id);
        }
        if ($session->status == '1' and is_null($session->t_start_at)) {
            $session->update([
                "status"    => '2',
                "t_start_at"    => $today,
            ]);
            return response()->json([
                'status' => 1,
                'msg'  => "successfully"
            ]);
        }
        if ($session->status == '2' and is_null($session->t_start_at)) {
            $session->update([
                "status"    => '10',
                "t_start_at"    => $today,
            ]);
            return response()->json([
                'status' => 1,
                'msg'  => "successfully"
            ]);
        }
    }

    /*
    public function classes_end(Request $request)
    {
        DB::beginTransaction();

        $validation = Validator::make($request->all(), [
            'class_id' => 'required|numeric',
            'homework' => 'required|string',
            'summary' => 'required|string',
            'notes' => 'nullable|string',
            'images' => 'required|min:1|file|mimes:jpeg,png,pdf|max:2048',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        $filename = '';
        $files = $request->file('images');

        if ($files) {
            $lastItem = end($files);

            foreach ($files as $file) {
                try {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs("uploads", $fileName, 'public');
                    $filename .= "uploads" . '/' . $fileName;

                    if ($file !== $lastItem) {
                        $filename .= ',';
                    }
                    return response()->json(["msg" => "file is: " . $filename]);

                } catch (\Exception $e) {
                    // Log or print the error message for debugging
                    return response()->json(["error" => $e->getMessage()]);
                }
            }
            return response()->json(["msg" => "ins " . $filename]);
        }

        return response()->json(["msg" => "no images"]);
        MemberCourseDetails::find($request->class_id)->update([
            'status' => '8',
            'homework' => $request->homework,
            'summary' => $request->summary,
            'note' => $request->notes,
            'files' => $filename,
        ]);

        DB::commit();
        return response()->json([
            'msg' => 'Submited successfully',
            'status' => 1
        ]);

        DB::rollBack();
        return response()->json([
            'msg' => 'Something is error, try again',
            'status' => 0
        ]);
    }
*/

    public function classes_end(Request $request)
    {
        DB::beginTransaction();

        try {
            $validation = Validator::make($request->all(), [
                'class_id' => 'required|numeric',
                'homework' => 'required|string',
                'summary' => 'required|string',
                'notes' => 'nullable|string',
                'images' => 'nullable|array|min:1',
                'images.*' => 'nullable|file|mimes:jpeg,png,pdf|max:2048',
            ]);

            if ($validation->fails()) {
                $data = array('errors' => $validation->errors());
                return response()->json($data, 422);
            }

            $filename = '';

            $files = $request->file('images');

            if (!is_null($files)) {
                $lastItem = end($files);

                foreach ($files as $file) {
                    try {
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs("uploads", $fileName, 'public');
                        $filename .= "uploads" . '/' . $fileName;

                        if ($file !== $lastItem) {
                            $filename .= ',';
                        }
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return response()->json(["error" => $e->getMessage()]);
                    }
                }
            }

            MemberCourseDetails::find($request->class_id)->update([
                'status' => '8',
                'homework' => $request->homework,
                'summary' => $request->summary,
                'note' => $request->notes,
                'files' => $filename,
            ]);

            $member_course_id = MemberCourseDetails::select('group_id', 'type', 'member_course_id', 'student_id', 'active_course_id', 'parent_id')->where('id', $request->class_id)->first();
            if ($member_course_id->group_id != null && $member_course_id->type == 3) {
                //sth
            } else {
                if ($member_course_id->type != "2") {
                    $total_course__sessions = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)->orderBy('student_date', 'ASC')->get();
                    $last_session = $total_course__sessions->last();
                    if ($last_session->id == $request->class_id) {
                        $this->renew_course($request->class_id);
                    }
                }
            }

            DB::commit();
            return response()->json([
                'msg' => 'Submitted successfully',
                'status' => 1
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'msg' => 'Something went wrong, please try again',
                'status' => 0
            ]);
        }
    }

    public function classes_absent(Request $request)
    {
        // try {
        DB::beginTransaction();
        $validation = Validator::make($request->all(), [
            'class_id' => 'required|numeric',
            'note' => 'nullable|string',
            'video' => 'nullable|mimetypes:video/mp4|max:10480',
        ], [
            // 'video.required' => 'Please upload a video file.',
            'video.mimetypes' => 'The uploaded file must be in MP4 format.',
            'video.max' => 'The video file size must not exceed 10 MB.',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        $familymember = MemberCourseDetails::select('parent_id', 'student_id')->where('id', $request->class_id)->first();
        $familymemberData = FamilyMembers::select('name')->where('id', $familymember->student_id)->first();
        $student_name = $familymemberData->name;

        $parentData = Student::select('phone', 'group_id')->where('id', $familymember->parent_id)->first();
        $sendToGroup = $parentData->group_id;
        $sendTonumber = $parentData->phone;

        $message = "*CLASS NOTIFICATION*\n*Student Name: $student_name*\n\nThe teacher has Marked the class for $student_name as an ABSENT Because our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.\n\n*There will be no Make-up class or adjustment in the invoice for this class.*\n\nPLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :" . route('student.privacy') . "\n\n*Note:* If you have already informed our Admins in advance for this leave, please chat us.";

        $filename = null;

        if ($request->hasFile('video')) {
            $files = $request->file('video');
            $filename = $this->uploadFile($files, 'uploads');
        }

        MemberCourseDetails::find($request->class_id)->update([
            'status' => '4',
            'note' => $request->note,
            'files' => $filename,
        ]);

        // edit this function to check parent notification channel and send the report via it
        $data = $this->whatsappSender(["$sendToGroup","$sendTonumber"], "$message");

        DB::commit();
        return response()->json([
            'msg' => 'Submited successfully',
            'status' => 1
        ]);

        // } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'msg' => 'Something is error, try again',
            'status' => 0
        ]);
        // }

    }

    public function approve_request(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required',
            'typo' => 'required',
            'message' => 'nullable',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        $id = $request->id;
        $cancelr = Cancel_request::find($id);
        $sessionID = $cancelr->class_id;

        if ($request->typo == '1') {
            // is approve
            if ($cancelr->type == '1') {
                // it is Automakup
                $this->sendClassUpdateByAllMethods($sessionID, "7", null, null, null, 0);  // student
                if ($cancelr->user_type == '1') {
                    $cancelBy = '6';
                } else if ($cancelr->user_type == '2') {
                    $cancelBy = '5';
                }

                MemberCourseDetails::find($sessionID)->update([
                    'status'   => $cancelBy,
                ]);

                $this->automackeupMethod($sessionID);

                $cancelr->update([
                    // 'admin_id' => Auth::user()->id,
                    'status' => '1'
                ]);

                return response()->json([
                    "status" => '1',
                    "msg"   => "Update successfully"
                ]);
            } elseif ($cancelr->type == '2') {
                // it is rechedual

                if ($cancelr->user_type == '1') {
                    // student
                    $cancelBy = '6';
                    $newdate = date('Y-m-d', strtotime("$cancelr->date"));
                    $newtime = date('H:i:s', strtotime("$cancelr->time"));
                } else if ($cancelr->user_type == '2') {
                    // teacher
                    $cancelBy = '5';

                    $teacher_time = date('Y-m-d H:i:s', strtotime("$cancelr->date $cancelr->time"));

                    $student_time = convertTimezone($teacher_time, $cancelr->timezone, parent_tz($cancelr->to_user));
                    $newdate = date(
                        'Y-m-d',
                        strtotime("$student_time")
                    );
                    $newtime = date(
                        'H:i:s',
                        strtotime("$student_time")
                    );
                }

                $this->sendClassUpdateByAllMethods($sessionID, "3", $newdate, $newtime, null, 0);  // student

                MemberCourseDetails::find($sessionID)->update([
                    'status'            => $cancelBy,
                ]);


                $this->setreschedualMethod($sessionID, $newdate, $newtime);
                $cancelr->update([
                    // 'admin_id' => Auth::user()->id,
                    'status' => '1'
                ]);


                return response()->json([
                    "status" => '1',
                    "msg"   => "Update successfully"
                ]);
            } else {
                return response()->json([
                    "status" => '0',
                    "msg"   => "Data entry wrong, refresh and try again",
                ]);
            }
        } else {
            // is rejected
            $this->sendClassUpdateByAllMethods($sessionID, "8", null, null, null, 1);  // teacher
            $cancelr->update([
                'status' => '2',
                "message" => $request->message
            ]);
            return response()->json([
                "status" => '1',
                "msg"   => "Request rejected successfully"
            ]);
        }
    }

    public function automackeupMethod($sessionID)
    {
        $sourse__id_session = MemberCourseDetails::select('active_course_id', 'id', 'teacher_time', 'student_time', 'class_status', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->find($sessionID);
        $memebr_course__id = $sourse__id_session->member_course_id; # get course id to select all courses

        $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->orderBy('student_date', 'ASC')->get();

        $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->parent_id)->first();
        $sendToGroupParent = $parentData->group_id;
        $sendTonumberParent = $parentData->phone;
        $studentName = student_name($sourse__id_session->student_id);
        $studentTime = date('h:i A', strtotime($sourse__id_session->student_time));
        // ***
        $messageParent = "*DETAILS OF TODAY'S LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be *made up at the end-of-course*\n\njazakallah khayrn";


        $teacherDate = Teacher::select('id', 'timezone', 'phone','group_id')->where('id', $sourse__id_session->teacher_id)->first();
        $sendToGroupTeacher = $teacherDate->group_id;
        $sendToPhoneTeacher = $teacherDate->phone;
        $teacherTime = date('h:i A', strtotime($sourse__id_session->teacher_time));

        $messageTeacher = "*DETAILS OF TODAY'S LESSON*\n\nThe session of *$studentName* at *$teacherTime* is marked as canceled it will be made up at the end-of-course\n\njazakallah khayrn";

        $last_session = $total_course__sessions->last();
        $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
        $last_session__date = $last_session->student_date; # date of last session

        $his__schedual = MemberCourse::select('schedule')->where('id', $memebr_course__id)->first();
        //** */
        $searchValue = $last_session__day;
        $collection = json_decode($his__schedual->schedule, true);

        $nextValue = null;
        $found = false;
        $nextTime = '';
        $nextDuration = '';
        foreach ($collection as $item) {
            if ($found) {
                $nextValue = $item['value'];
                $nextTime = $item['time'];
                $nextDuration = $item['duration'];
                break;
            }

            if ($item['value'] === $searchValue) {
                $found = true;
            }
        }

        if ($nextValue !== null) {
            // return "Next value after '$searchValue' is: $nextValue";
            $next_schedual__day = day_code($nextValue);
            $next_schedual__time = $nextTime;
            $next_schedual__duration = $nextDuration;

            $parent_tz  = parent_tz($parentData->id); # get parent tz from DB

            $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date

            // Day of the week you want to find (0 for Sunday)
            $targetDay = $next_schedual__day;

            // Calculate the number of days to the target day
            $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;

            // Calculate the date of the first Sunday after the specific date
            $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);

            // Output the result
            $new_date_of_makup = $firstSundayAfter->toDateString();

            $teacher_tz = teacher_tz($teacherDate->id); # get tz from DB

            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $sourse__id_session->parent_id;
                $classesinputs['student_id']            = $sourse__id_session->student_id;
                $classesinputs['teacher_id']            = $sourse__id_session->teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = $targetDay;
                $classesinputs['duration']              = $next_schedual__duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from']       = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status']             = 11; # Status of payment (course status)
                $classesinputs['class_status']          = $sourse__id_session->class_status;
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id']      = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        } else {
            // return "No value found after '$searchValue' ". end($collection)['value'];
            $next_schedual__day = day_code(reset($collection)['value']);
            $next_schedual__time = reset($collection)['time'];
            $next_schedual__duration = reset($collection)['duration'];

            $parent_tz  = parent_tz($parentData->id); # get parent tz from DB


            $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date


            // Day of the week you want to find (0 for Sunday)
            $targetDay = $next_schedual__day;

            // Calculate the number of days to the target day
            $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;

            // Calculate the date of the first Sunday after the specific date
            $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);

            // Output the result
            $new_date_of_makup = $firstSundayAfter->toDateString();

            $teacher_tz = teacher_tz($teacherDate->id); # get tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $sourse__id_session->parent_id;
                $classesinputs['student_id']            = $sourse__id_session->student_id;
                $classesinputs['teacher_id']            = $sourse__id_session->teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = $targetDay;
                $classesinputs['duration']              = $next_schedual__duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from']       = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status']             = 11; # Status of payment (course status)
                $classesinputs['class_status']          = $sourse__id_session->class_status;
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id']      = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        }


        // send message two times for parent and teacher
        $data1 = $this->whatsappSender(["$sendToGroupParent","$sendTonumberParent"], "$messageParent");
        $data2 = $this->whatsappSender(["$sendToGroupTeacher","$sendToPhoneTeacher"], "$messageTeacher");
    }

    public function setreschedualMethod($sessionID, $newdate, $newtime)
    {
        // no make-up it is reschdual
        $classDetails = MemberCourseDetails::select('student_id', 'duration', 'parent_id', 'teacher_id', 'teacher_time', 'teacher_date', 'student_time', 'student_date')->find($sessionID);

        $parentData = Student::select('timezone','phone', 'group_id')->find($classDetails->parent_id);
        $sendToGroupParent = $parentData->group_id;
        $sendToPhoneParent = $parentData->phone;

        $teacherDate = Teacher::select('timezone', 'phone','group_id')->find($classDetails->teacher_id);
        $sendToGroupTeacher = $teacherDate->group_id;
        $sendToPhoneTeacher = $teacherDate->phone;


        $date =  date("Y-m-d", strtotime($newdate));
        $time =  date("H:i", strtotime($newtime));

        $teacher_tz = $teacherDate->timezone; # get tz from DB
        $parent_tz  = $parentData->timezone; # get parent tz from DB
        $system_tz  = system_tz(); # get system tz from DB

        $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

        $duration = $classDetails->duration;
        $teacher_id = $classDetails->teacher_id;

        $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);
        if ($checkTeacher[0]) {

            $newClass = MemberCourseDetails::find($sessionID)->replicate();

            // MemberCourseDetails::find($request->class_id)->update([
            $newClass->admin_date        = date('Y-m-d', strtotime($system_time));
            $newClass->student_date      = $student_time;
            $newClass->teacher_date      = date('Y-m-d', strtotime($teacher_time));
            $newClass->admin_time        = date('H:i', strtotime($system_time));
            $newClass->student_time      = $student_time;
            $newClass->teacher_time      = date('H:i', strtotime($teacher_time));
            $newClass->reschedual_from   = $sessionID;
            $newClass->status   = '1';
            $newClass->re_status   = "9";

            $newClass->save();
            // ]);
        } else {
            return response()->json([
                'msg' => "Teacher has session in this time",
                'status' => 0
            ], 200);
        }

        $studentName = student_name($classDetails->student_id);
        $studentTime = date('h:i A', strtotime($classDetails->student_time));
        $oldTeacherTime = date('h:i A', strtotime($classDetails->teacher_time));

        $messageParent = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be made up at *$date " . date('h:i A', strtotime($time)) . "* Please be in time\n\njazakallah khayrn";

        $teacherNewDate = date('Y-m-d', strtotime($teacher_time));
        $teacherNewtime = date('h:i A', strtotime($teacher_time));

        $messageTeacher = "*DETAILS OF LESSON*\n\nSession of *$studentName* at *$oldTeacherTime* is marked as canceled it will be made up at *$teacherNewDate $teacherNewtime* Please Be in time\n\njazakallah khayrn";

        // send message two times for parent and teacher
        $data1 = $this->whatsappSender(["$sendToGroupParent","$sendToPhoneParent"], "$messageParent");
        $data2 = $this->whatsappSender(["$sendToGroupTeacher","$sendToPhoneTeacher"], "$messageTeacher");
    }
}
