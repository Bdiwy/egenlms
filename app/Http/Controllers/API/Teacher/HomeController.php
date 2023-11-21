<?php

namespace App\Http\Controllers\API\Teacher;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\MemberCourse;
use App\Models\Whatsapp_sender;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Cancel_request;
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
                ->get();
            } else {
                $from = Carbon::parse($request->from)->format('Y-m-d');
                $to = Carbon::parse($request->to)->format('Y-m-d');

                $member_courses = $teacher->member_course_datails()
                ->whereDate('teacher_date','>=', $from)
                ->whereDate('teacher_date','<=', $to)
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
                $data = array('errors'=> $validation->errors());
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
                'to_user'=> $class_duration->parent_id,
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
        $teacher = Auth::guard('teacher-api')->user();

        $requesty_classes = Cancel_request::where([['user_id', $teacher->id], ['user_type', '2']])->get();

        $data = [];
        foreach ($requesty_classes as $reqy) {
            $dde = array([
                "id"    => $reqy->id,
                "status" => $reqy->status,
                "date"  => $reqy->updated_at->diffForHumans(),
                "message"  => $reqy->message,
                "seen"  => $reqy->seen,
                "student_name" => student_name(MemberCourseDetails::select('student_id')->find($reqy->class_id)->student_id)

            ]);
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


    public function set_enter_class(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'class_id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d h:i');

        $class_duration = MemberCourseDetails::where('id', $request->class_id)->first();
        if ($class_duration->status == '1' and is_null($class_duration->t_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '2',
                "t_start_at"    => $today,
            ]);
            return response()->json([
                'status' => 1,
                'msg'  => "successfully"
            ]);
        }
        if ($class_duration->status == '2' and is_null($class_duration->t_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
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

            MemberCourseDetails::find($request->class_id)->update([
                'status' => '8',
                'homework' => $request->homework,
                'summary' => $request->summary,
                'note' => $request->notes,
                'files' => $filename,
            ]);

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
            'video' => 'required|mimetypes:video/mp4|max:10480',
        ], [
            'video.required' => 'Please upload a video file.',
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
        $data = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");
        if ($data == '505') {
            session()->flash('danger', 'There is error with send notification on whatsapp');
            // return redirect()->back();
        }

        if ($data == '404') {
            $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
        } 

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
}
