<?php

namespace App\Http\Controllers\API\Student;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;

use App\Models\NewRequest;
use App\Models\UserNotifay;
use App\Models\MemberCourse;
use App\Models\Payment_mode;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
use App\Models\Cancel_request;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use App\Http\Resources\Student\MemberCourseResource;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use App\Http\Resources\Student\MemberCourseDetailsResource;

class HomeController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('api.middleware:student-api', ["except" => ['privacyAndPolicy']]);
    }

    private function validation(Request $request, $validation)
    {
        $validator = Validator::make($request->all(), $validation);

        if ($validator->fails()) {
            return $this->sendResponse(["message" => "Validation error", "errors" => $validator->errors()->all()], 422);
        }

        $student = Auth::guard('student-api')->user();

        if ($request->parent_id != $student->id) {
            return $this->sendResponse(['message' => "Not Authorized To View This Page"], 401);
        }

        return $student;
    }

    public function home(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'date' => ['required', 'date'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $total_minutes = 0;
        $remaining_minutes = 0;
        $finished_minutes = 0;
        $extra_minutes = 0;

        $classes = [];

        $classes_data = MemberCourseDetails::with(['student' => fn ($query) => $query->select('id')])->where('parent_id', $request->parent_id)
            ->whereIn("type", [1, 2])
            ->whereIn('class_status', ['1', '2', '5'])
            ->orderBy('student_date')
            ->orderBy('student_time')
            ->get();

        foreach ($classes_data as $class) {
            if ($class->type == 1) {
                $total_minutes += $class->duration;
                if (in_array($class->status, ['1', '2', '10'])) {
                    $remaining_minutes += $class->duration;
                } else if (in_array($class->status, ['4', '8'])) {
                    $finished_minutes += $class->duration;
                }
            }

            if (($request->date == $class->student_date)) {
                $classes[] = [
                    "id" => $class->id,
                    "status" => $class->status,
                    "class_date" => $class->student_date,
                    "class_time" => $class->student_time,
                    "class_duration" => $class->duration,
                    "image" => $class->teacher->image ?? "https://ui-avatars.com/api/?name=" .  $class->teacher->first_name . "+" . $class->teacher->last_name . "&background=random&rounded=true&bold=true&uppercase=true",
                    "type" => $class->type,
                    "s_start_at" => $class->s_start_at,
                    "t_start_at" => $class->t_start_at,
                    "course_name" => course_name($class->active_course_id),
                    "student_name" => student_name($class->student_id),
                    "teacher_name" => teacher_name(!is_null($class->teacher_id) ? $class->teacher_id : null), // ->
                    "link" => route("student.session.classRoom", [base64_encode($class->id), 1])
                ];
            }
        }

        $group_sessions = GroupSessions::with(['student' => fn ($query) => $query->select('id', 'name'), 'member_course_session' => fn ($query) => $query->select('id', 'teacher_id', 'active_course_id'), 'group' => fn ($query) => $query->select('id', 'students', 'total_hours', 'name')])
            ->where('parent_id', $request->parent_id)
            ->whereIn('class_status', ['1', '2', '5'])
            ->orderBy('student_date')
            ->orderBy('student_time')
            ->get();

        $done_groups = [];

        foreach ($group_sessions as $class) {
            $students = [];
            if (!in_array($class->group_id, $done_groups)) {
                $students = FamilyMembers::where('parent_id', $parent->id)->whereIn('id', array_keys($class->group->students))->select('id')->get();
                $total_minutes += $class->group->total_hours * 60 * count($students);
                $done_groups[] = $class->group_id;
            }

            if (in_array($class->status, ['1', '2', '10'])) {
                $remaining_minutes += $class->duration;
            } else if (in_array($class->status, ['4', '8'])) {
                $finished_minutes += $class->duration;
            }

            if ($request->date == $class->student_date) {
                $classes[] = [
                    "id" => $class->session_id,
                    "status" => $class->status,
                    "class_date" => $class->student_date,
                    "class_time" => $class->student_time,
                    "class_duration" => $class->duration,
                    "image" => $class->member_course_session->teacher->image ?? "https://ui-avatars.com/api/?name=" .  $class->member_course_session->teacher->first_name . "+" . $class->member_course_session->teacher->last_name . "&background=random&rounded=true&bold=true&uppercase=true",
                    "group_name" => $class->group->name,
                    "type" => 3,
                    "s_start_at" => $class->s_start_at,
                    "t_start_at" => $class->member_course_session->t_start_at,
                    "course_name" => course_name($class->member_course_session->active_course_id),
                    "student_name" => student_name($class->student_id),
                    "students" => $students,
                    "teacher_name" => teacher_name($class->member_course_session->teacher_id), // ->
                    "link" => route("student.session.classRoom", [base64_encode($class->session_id), 1])
                ];
            }
        }

        usort($classes, function ($a, $b) {
            return strcmp($a['class_time'], $b['class_time']);
        });

        $today = Carbon::now($parent->timezone)->format("Y-m-d H:i");

        $cancel_requests = Cancel_request::where('to_user', Auth::guard('student-api')->user()->id)
            ->orWhere('user_id', Auth::guard('student-api')->user()->id)
            ->whereExists(function ($query) {
                $query
                    ->selectRaw(1)
                    ->from('member_course_details')
                    ->whereColumn('member_course_details.id', 'cancel_requests.class_id');
            });

        $filtered_cancel_requests = [];
        foreach ($cancel_requests->get() as $cancel_request) {
            $session = MemberCourseDetails::select('student_id', 'student_date', 'student_time')->find($cancel_request->class_id);
            if ((($cancel_request->status == 0) or (in_array($cancel_request->status, [1, 2]) and Carbon::parse($cancel_request->updated_at)->diffInDays($today) <= 0)) and !is_null($session)) {
                if ($cancel_request->user_type == 1) {
                    $from = parent_name($cancel_request->user_id);
                    $to = teacher_name($cancel_request->to_user);
                } else {
                    $from = teacher_name($cancel_request->user_id);
                    $to = parent_name($cancel_request->to_user);
                }

                if ($cancel_request->user_type == '1') {
                    // teacher is send his timezone set
                    # 1->Stusent || 2->Teacher
                    $date = $cancel_request->date;
                    $time = $cancel_request->time;
                } else {
                    // timezone exist belong to student
                    $dateold = $cancel_request->date;
                    $timeold = $cancel_request->time;

                    $londonDateTime = Carbon::parse("$dateold $timeold", "$cancel_request->timezone");

                    if ($cancel_request->user_type == 1) {
                        $cairoDateTime = $londonDateTime->setTimezone(parent_tz($cancel_request->user_id));
                    } else {
                        $cairoDateTime = $londonDateTime->setTimezone(parent_tz($cancel_request->to_user));
                    }

                    $date = date('Y-m-d', strtotime($cairoDateTime));
                    $time = date('H:i', strtotime($cairoDateTime));
                }

                $filtered_cancel_requests[] = [
                    "id" => $cancel_request->id,
                    "from" => $from, "to" => $to,
                    "from_type" => $cancel_request->user_type,
                    "type" => $cancel_request->type,
                    "status" => $cancel_request->status,
                    "date" => $cancel_request->updated_at->diffForHumans(),
                    "from_date" => $session->student_date,
                    "from_time" => $session->student_time,
                    "session_date" => $date,
                    "session_time" => $time,
                    "message" => $cancel_request->message,
                    "seen" => $cancel_request->seen,
                ];
            }
        }

        $data = [
            "subscription" => [
                'total_hours' => $total_minutes / 60,
                'remaining_hours' => $remaining_minutes / 60,
                'finished_hours' => $finished_minutes / 60,
                'extra_hours' => $extra_minutes / 60,
            ],
            "classes" => $classes,
            "cancel_requests" => $filtered_cancel_requests,
        ];

        return $this->sendResponse($data);
    }

    public function filter(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'date_format:Y-m-d H:i'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $start_datetime = $request->date;
        $end_datetime = $request->end_date;

        $minDatetime = min($start_datetime, $end_datetime);
        $maxDatetime = max($start_datetime, $end_datetime);

        $classes = [];

        if (!is_null($request->end_date) && $request->end_date !== '') {
            $classes_data = MemberCourseDetails::with(['student' => fn ($query) => $query->select('id')])
                ->where('parent_id', $request->parent_id)
                ->whereIn("type", [1, 2])
                ->whereIn('class_status', ['1', '2', '5'])
                ->whereBetween(DB::raw("CONCAT(student_date, ' ', student_time)"), [$minDatetime, $maxDatetime])
                ->orderBy('student_time')
                ->get();
        } else {
            $classes_data = MemberCourseDetails::with(['student' => fn ($query) => $query->select('id')])->where('parent_id', $request->parent_id)
                ->whereIn("type", [1, 2])
                ->whereIn('class_status', ['1', '2', '5'])
                ->where("student_date", explode(" ", $request->date)[0])
                ->orderBy('student_time')
                ->get();
        }

        foreach ($classes_data as $class) {
            $classes[] = [
                "id" => $class->id,
                "status" => $class->status,
                "class_date" => $class->student_date,
                "class_time" => $class->student_time,
                "class_duration" => $class->duration,
                "image" => $class->teacher->image ?? "https://ui-avatars.com/api/?name=" .  $class->teacher->first_name . "+" . $class->teacher->last_name . "&background=random&rounded=true&bold=true&uppercase=true",
                "type" => $class->type,
                "s_start_at" => $class->s_start_at,
                "t_start_at" => $class->t_start_at,
                "course_name" => course_name($class->active_course_id),
                "student_name" => student_name($class->student_id),
                "teacher_name" => teacher_name(!is_null($class->teacher_id) ? $class->teacher_id : null), // ->
                "link" => route("student.session.classRoom", [base64_encode($class->id), 1])
            ];
        }

        if (!is_null($request->end_date) && $request->end_date !== '') {
            $group_sessions = GroupSessions::with(['student' => fn ($query) => $query->select('id', 'name'), 'member_course_session' => fn ($query) => $query->select('id', 'teacher_id', 'active_course_id'), 'group' => fn ($query) => $query->select('id', 'students', 'total_hours', 'name')])
                ->where('parent_id', $request->parent_id)
                ->whereIn('class_status', ['1', '2', '5'])
                ->whereBetween(DB::raw("CONCAT(student_date, ' ', student_time)"), [$minDatetime, $maxDatetime])
                ->orderBy('student_date')
                ->orderBy('student_time')
                ->get();
        } else {
            $group_sessions = GroupSessions::with(['student' => fn ($query) => $query->select('id', 'name'), 'member_course_session' => fn ($query) => $query->select('id', 'teacher_id', 'active_course_id'), 'group' => fn ($query) => $query->select('id', 'students', 'total_hours', 'name')])
                ->where('parent_id', $request->parent_id)
                ->whereIn('class_status', ['1', '2', '5'])
                ->where('student_date', explode(" ", $request->date)[0])
                ->orderBy('student_date')
                ->orderBy('student_time')
                ->get();
        }

        foreach ($group_sessions as $class) {
            $classes[] = [
                "id" => $class->session_id,
                "status" => $class->status,
                "class_date" => $class->student_date,
                "class_time" => $class->student_time,
                "class_duration" => $class->duration,
                "image" => $class->member_course_session->teacher->image ?? "https://ui-avatars.com/api/?name=" .  $class->member_course_session->teacher->first_name . "+" . $class->member_course_session->teacher->last_name . "&background=random&rounded=true&bold=true&uppercase=true",
                "group_name" => $class->group->name,
                "type" => 3,
                "s_start_at" => $class->s_start_at,
                "t_start_at" => $class->member_course_session->t_start_at,
                "course_name" => course_name($class->member_course_session->active_course_id),
                "student_name" => student_name($class->student_id),
                "teacher_name" => teacher_name($class->member_course_session->teacher_id), // ->
                "link" => route("student.session.classRoom", [base64_encode($class->session_id), 1])
            ];
        }

        usort($classes, function ($a, $b) {
            return strcmp($a['class_time'], $b['class_time']);
        });

        return $this->sendResponse($classes);
    }

    public function cancelRequest(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'class_id' => ['required', 'numeric'],
            'type' => ['required', 'in:1,2'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $timezone = $parent->timezone;
        if ($request->type == '1') {
            // auto-makeup

            $session = MemberCourseDetails::select('type', 'teacher_id')->find($request->class_id);
            if ($session->type == "2") {
                return $this->sendResponse([
                    'message'   => "Can't makeup for Trials",
                ], 403);
            }

            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $parent->id,
                'to_user' => $session->teacher_id,
                'status' => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                'timezone' => $timezone,
                "user_type" => '1', # 1-> student # 2-> teacher

            ]);

            $this->sendClassUpdateByAllMethods($request->class_id, "9", reciever: 1);

            if ($data) {
                return $this->sendResponse([
                    'message' => 'Sent request successfully, You still have to be in the class on time until you receive a response from admins',
                ]);
            } else {
                return response()->json([
                    'message' => 'Something is error, try again',
                ], 500);
            }
        }
        if ($request->type == '2') {
            // reschedual

            $validation = Validator::make($request->all(), [
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required|date_format:H:i',
            ]);

            $date = Carbon::parse($request->date)->format('Y-m-d');
            $time = Carbon::parse($request->time)->format('H:i');

            if ($validation->fails()) {
                return $this->sendResponse($validation->errors(), 422);
            }


            $session = MemberCourseDetails::select('teacher_id', 'duration')->find($request->class_id);


            $default_courses = [];

            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $session->teacher_id)
                ->where('id', '!=', $session->id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time", $timezone);
            $datetime->setTimezone($session->teacher->timezone);
            $duration = $session->duration;

            $result = checkAvailablitiyTeacher($datetime->format("Y-m-d H:i"), $duration, $default_courses, $check_sessions);


            if (!$result[0]) {
                return $this->sendResponse([
                    'message' => 'Teacher is not available at this time'
                ], 409);
            }

            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $parent->id,
                'to_user' => $session->teacher_id,
                'status' => '0',
                "type" => '2', # 2->is reschedual ## 1-> makup
                'date' => $date,
                'time' => $time,
                'timezone' => $timezone,
                "user_type" => '1', # 1-> student # 2-> teacher

            ]);

            $this->sendClassUpdateByAllMethods($request->class_id, "9", $date, $time, reciever: 1);

            if ($data) {
                return $this->sendResponse([
                    'message' => 'Sent request successfully, You still have to be in the class on time until you receive a response from Admin',
                ]);
            } else {
                return response()->json([
                    'message' => 'Something is error, try again',
                ], 500);
            }
        }
    }

    public function set_request_seen(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'requests_ids' => ['required', 'array'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $cancel_request = Cancel_request::whereIn("id", $request->requests_ids)->update(['seen' => '1']);

        if ($cancel_request) {
            return $this->sendResponse([
                'message' => "Successfully",
            ]);
        } else {

            return $this->sendResponse([
                'message' => "Error, try again",
            ], 500);
        }
    }

    public function cancel_action(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'request_id' => ['required', 'numeric'],
            'action' => ['required', 'numeric', 'in:1,2'],
            'message' => ['nullable', 'string'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $cancel_request = Cancel_request::find($request->request_id);
        $session_id = $cancel_request->class_id;

        if ($request->action == 1) {
            // approve
            if ($cancel_request->type == '1') {
                // automakup

                if ($cancel_request->user_type == '1') {
                    $cancelBy = '6';
                } else if ($cancel_request->user_type == '2') {
                    $cancelBy = '5';
                }

                MemberCourseDetails::find($session_id)->update([
                    'status'   => $cancelBy,
                ]);

                $this->automackeupMethod($session_id);

                $cancel_request->update([
                    'status' => '1'
                ]);

                $this->sendClassUpdateByAllMethods($session_id, "7", reciever: 1);

                return $this->sendResponse([
                    "message"   => "Canceled successfully"
                ]);
            } elseif ($cancel_request->type == '2') {
                // rechedual

                if ($cancel_request->user_type == '1') {
                    // student
                    $cancelBy = '6';
                    $newdate = date('Y-m-d', strtotime("$cancel_request->date"));
                    $newtime = date('H:i:s', strtotime("$cancel_request->time"));
                } else if ($cancel_request->user_type == '2') {
                    // teacher
                    $cancelBy = '5';

                    $teacher_time = date('Y-m-d H:i:s', strtotime("$cancel_request->date $cancel_request->time"));

                    $student_time = convertTimezone($teacher_time, $cancel_request->timezone, parent_tz($cancel_request->to_user));
                    $newdate = date(
                        'Y-m-d',
                        strtotime("$student_time")
                    );
                    $newtime = date(
                        'H:i:s',
                        strtotime("$student_time")
                    );
                }


                MemberCourseDetails::find($session_id)->update([
                    'status'            => $cancelBy,
                ]);

                $this->setReschedualMethod($session_id, $newdate, $newtime);
                $cancel_request->update([
                    'status' => '1'
                ]);

                $this->sendClassUpdateByAllMethods($session_id, "3", $newdate, $newtime, reciever: 1);

                return $this->sendResponse([
                    "message"   => "Class rescheduled successfully"
                ]);
            } else {
                return $this->sendResponse([
                    "message"   => "Data entry wrong, refresh and try again",
                ]);
            }
        } else {
            // rejected
            $this->sendClassUpdateByAllMethods($session_id, "8", null, null, null, 1);  // teacher
            $cancel_request->update([
                'status' => '2',
                "message" => $request->message
            ]);

            return $this->sendResponse([
                "message"   => "Request rejected successfully"
            ]);
        }

        return $this->sendResponse([
            'message' => "Error, try again",
        ], 500);
    }

    public function setReschedualMethod($sessionID, $newdate, $newtime)
    {
        $classDetails = MemberCourseDetails::select('student_id', 'duration', 'parent_id', 'teacher_id', 'teacher_time', 'teacher_date', 'student_time', 'student_date')->find($sessionID);

        $parentData = Student::select('timezone', 'phone', 'group_id')->find($classDetails->parent_id);
        $sendToGroupParent = $parentData->group_id;
        $sendToPhoneParent = $parentData->phone;

        $teacherDate = Teacher::select('timezone', 'phone', 'group_id')->find($classDetails->teacher_id);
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

        $studentName = student_name($classDetails->student_id);
        $studentTime = date('h:i A', strtotime($classDetails->student_time));
        $oldTeacherTime = date('h:i A', strtotime($classDetails->teacher_time));

        $messageParent = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be made up at *$date " . date('h:i A', strtotime($time)) . "* Please be in time\n\njazakallah khayrn";

        $teacherNewDate = date('Y-m-d', strtotime($teacher_time));
        $teacherNewtime = date('h:i A', strtotime($teacher_time));

        $messageTeacher = "*DETAILS OF LESSON*\n\nSession of *$studentName* at *$oldTeacherTime* is marked as canceled it will be made up at *$teacherNewDate $teacherNewtime* Please Be in time\n\njazakallah khayrn";

        // send message two times for parent and teacher
        $this->whatsappSender(["$sendToGroupParent", "$sendToPhoneParent"], "$messageParent");
        $this->whatsappSender(["$sendToGroupTeacher", "$sendToPhoneTeacher"], "$messageTeacher");
    }

    public function getNotifications(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $notifications_data = UserNotifay::where([['user_id', $parent->id], ['user_type', '1']])->whereIn("type", [2, 3])->orderBy("created_at", "DESC")->get();
        $notifications = [];
        foreach ($notifications_data as $notification) {
            if ($notification->type == "2") {
                // reminder
                $notification_data = [
                    "id" => $notification->id,
                    "title" => "Reminder",
                    "body"  => $notification->text,
                    // "action"  => null,
                    "type" => $notification->type,
                    "date"  => $notification->created_at->diffForHumans(),
                    "seen"  => $notification->seen,
                ];
            }

            if ($notification->type == "3") {
                // class update
                $notification_data = [
                    "id" => $notification->id,
                    "title" => "Session Update",
                    "body"  => $notification->text,
                    // "action"  => null,
                    "type" => $notification->type,
                    "date"  => $notification->created_at->diffForHumans(),
                    "seen"  => $notification->seen,
                ];
            }

            $notifications[] = $notification_data;
        }

        return $this->sendResponse([
            'notifications' => $notifications,
        ]);
    }

    public function set_seen(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'notifications_ids' => ['required', 'array'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $request = UserNotifay::whereIn("id", $request->notifications_ids)->update(['seen' => '1']);

        if ($request) {
            return $this->sendResponse([
                'message' => "Successfully",
            ]);
        } else {

            return $this->sendResponse([
                'message' => "Error, try again",
            ], 500);
        }
    }

    public function getInvoices(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $invoices_data = $parent->invoices;
        $invoices = [];
        foreach ($invoices_data as $invoice) {
            $total = $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) + $invoice->additional;

            if ($invoice->manual_invoices) {
                foreach ($invoice->manual_invoices as $custom_invoice) {
                    $total += $custom_invoice->price * (1 - $custom_invoice->discount) * (1 + $custom_invoice->fees) + $custom_invoice->additional;
                }
            }

            if (!is_null($invoice->gateway)) {
                $payment_method = $invoice->payment_mode->payment_method;
                $payment_method_details = $invoice->payment_mode;
            } else {
                if (is_null($parent->payment_mode)) {
                    $payment_method = 1; // paypal default
                    $payment_method_details = Payment_mode::where("payment_method", 1)->first();
                } else {
                    $payment_method = $parent->payment_mode->payment_method;
                    $payment_method_details = $parent->payment_mode;
                }
            }

            switch ($payment_method) {
                case 1:
                    $link = route('student.pay_invoices', base64_encode($invoice->serial));
                    break;
                case 2:
                    $link = route('student.pay_strip_invoices', base64_encode($invoice->serial));
                    break;
                case 3:
                    $link = route('student.pay_custom', base64_encode($invoice->serial));
                    break;
                default:
                    $link = route('student.pay_invoices', base64_encode($invoice->serial));
            }

            if (is_array($invoice->member_course_id)) {
                $member_course = MemberCourse::find($invoice->member_course_id[0]);
                if (is_null($member_course)) {
                    $course_description = "default";
                } else {
                    if (is_null($member_course->course_id)) {
                        $course_description = "default";
                    } else {
                        $course_description = $member_course->course->name ?? "default";
                    }
                }
            } else {
                $course_description = $invoice->member_course_id ?? "default";
            }

            $data = [
                "id" => $invoice->id,
                "title" => "Invoice Reminder",
                "link"  => $link,
                "due_date" => $invoice->due_date,
                "status" => $invoice->status == 0 ? false : true,
                "total" => $total,
                "payment_method" => $payment_method,
                "payment_details" => is_null($invoice->gateway) && is_null($parent->payment_mode) ? [] : [$payment_method_details->key1, $payment_method_details->key2],
                "date"  => $invoice->created_at->diffForHumans(),
                "currency"  => $invoice->currency,
                "course_decription" => $course_description,
            ];
            $invoices[] = $data;
        }

        // Sort the invoices array
        usort($invoices, function ($a, $b) {
            if ($a['status'] === $b['status']) {
                return strtotime($a['due_date']) - strtotime($b['due_date']);
            }
            return $a['status'] - $b['status'];
        });

        return $this->sendResponse([
            'invoices' => $invoices,
        ]);
    }

    public function updateInvoicePayment(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
            'invoice_id' => ['required', 'exists:invoices,id']
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $invoice = Invoice::find($request->invoice_id);

        if (is_null($invoice)) {
            return $this->sendResponse(["message" => "Invoice not found, try again"], 404);
        }

        $invoice->update(["status" => true]);

        return $this->sendResponse([
            'message' => "Success",
        ]);
    }

    public function getSchedule(Request $request)
    {
        $parent = $this->validation($request, [
            'parent_id' => ['required', 'numeric'],
        ]);

        if (!($parent instanceof Student)) {
            return $parent;
        }

        $arry_of_days = collect(['Sat' => [], 'Sun' => [], 'Mon' => [], 'Tue' => [], 'Wed' => [], 'Thu' => [], 'Fri' => []]);
        $arry = array('Sat' => [], 'Sun' => [], 'Mon' => [], 'Tue' => [], 'Wed' => [], 'Thu' => [], 'Fri' => []);

        $member_courses = $parent->member_course;
        if ($member_courses) {
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            if ($sched->value == $arry_of_day) {
                                $timeParts = explode(':', $sched->time);
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                                $formattedTime = $currentDate->format('h:i A');

                                $new_data = array(
                                    'course_name' => $member_course->course->name,
                                    'student_name' => student_name($member_course->family_member_id),
                                    'teacher_name' => teacher_name($member_course->teacher_id),
                                    'class_time' => $formattedTime,
                                    'class_duration' => $sched->duration,
                                    'type' => 1,
                                );
                                $arry[$arry_of_day][] = $new_data;
                            }
                        }
                    }
                }
            }
        }

        $studentIds = $parent->familyMembers()->pluck('id')->toArray();

        if (!empty($studentIds)) {
            $groups = Group::where(function ($query) use ($studentIds) {
                foreach ($studentIds as $id) {
                    $query->orWhereRaw('students LIKE ?', ['%"' . $id . '":%']);
                }
            })->get();
            foreach ($groups as $group) {
                $schedule = $group->schedule;
                $students = FamilyMembers::where('parent_id', $parent->id)->whereIn('id', array_keys($group->students))->select('id', 'name')->get();
                $schedule = json_decode($schedule);
                $teacher_tz = teacher_tz($group->teacher_id);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            if ($sched->value == $arry_of_day) {
                                $timeParts = explode(':', $sched->time);
                                $currentDate = Carbon::now($parent->timezone);
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0);
                                $convertedTime = $currentDate->setTimezone($teacher_tz);
                                $formattedTime = $convertedTime->format('H:i');

                                $newIndex = $this->convertTimeAndGetDayIndex($sched->time, day_name(day_name_fun($sched->value)), $parent->timezone, $teacher_tz);

                                $new_data = array(
                                    'course_name' => course_name($group->course_id),
                                    'teacher_name' => teacher_name($group->teacher_id),
                                    'class_time' => $formattedTime,
                                    'class_duration' => $sched->duration,
                                    'students' => $students,
                                    'type' => 2,
                                );
                                $arry[day_name($newIndex, "short")][] = $new_data;
                            }
                        }
                    }
                }
            }
        }

        foreach ($arry as $day => &$schedules) {
            usort($schedules, function ($a, $b) {
                return strtotime($a['class_time']) - strtotime($b['class_time']);
            });
        }

        return $this->sendResponse($arry);
    }

    function convertTimeAndGetDayIndex($time, $day, $fromTimezone, $toTimezone)
    {
        // Create a Carbon instance for the given time, day, and timezone
        $dateTimeString = $day . ' ' . $time;
        $dateTime = Carbon::createFromFormat('l H:i', $dateTimeString, $fromTimezone);

        // Convert the time to the desired timezone
        $convertedDateTime = $dateTime->setTimezone($toTimezone);

        // Get the day of the week index (0 for Saturday, 1 for Sunday, etc.)
        $dayIndex = ($convertedDateTime->dayOfWeek + 1) % 7;

        return $dayIndex;
    }
}
