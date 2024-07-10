<?php

namespace App\Http\Controllers\API\Teacher;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use App\Models\UserNotifay;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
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

    private function validation(Request $request, $validation, $messages = [])
    {
        $validator = Validator::make($request->all(), $validation);

        if ($validator->fails()) {
            return $this->sendResponse(["message" => "Validation error", "errors" => $validator->errors()->all()], 422);
        }

        $teacher = Auth::guard('teacher-api')->user();

        if ($request->teacher_id != $teacher->id) {
            return $this->sendResponse(['message' => "Not Authorized To View This Page"], 401);
        }

        return $teacher;
    }


    public function home(Request $request)
    {
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
            'date' => ['required', 'date'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
        }

        $classes = [];

        $classes_data = MemberCourseDetails::where('teacher_id', $request->teacher_id)
            ->whereIn('class_status', ['1', '2', '5'])
            ->orderBy('teacher_date')
            ->orderBy('teacher_time')
            ->get();

        foreach ($classes_data as $class) {
            if (($request->date == $class->teacher_date)) {
                $students = [];
                if (!is_null($class->group_id)) {
                    $students_data = FamilyMembers::select('id', 'name')->whereIn('id', array_keys($class->group->students))->get();
                    foreach ($students_data as $student) {
                        $students[] = [
                            "id" => $student->id,
                            "name" => $student->name,
                        ];
                    }
                }

                $classes[] = [
                    "id" => $class->id,
                    "status" => $class->status,
                    "class_date" => $class->teacher_date,
                    "class_time" => $class->teacher_time,
                    "class_duration" => $class->duration,
                    "image" => $class->parent->image ?? "https://ui-avatars.com/api/?name=" . join("+", explode(" ", parent_name($class->parent_id))) . "&background=random&rounded=true&bold=true&uppercase=true",
                    "type" => $class->type,
                    "s_start_at" => $class->s_start_at,
                    "t_start_at" => $class->t_start_at,
                    "course_name" => course_name($class->active_course_id),
                    "student_name" => is_null($class->group_id) ? student_name($class->student_id) : $class->group->name,
                    "teacher_name" => teacher_name(!is_null($class->teacher_id) ? $class->teacher_id : null), // ->
                    "students" => $students,
                    "link" => route("student.session.classRoom", [base64_encode($class->id), 2])
                ];
            }
        }

        usort($classes, function ($a, $b) {
            return strcmp($a['class_time'], $b['class_time']);
        });

        $today = Carbon::now($teacher->timezone)->format("Y-m-d H:i");

        $cancel_requests = Cancel_request::where('to_user', $teacher->id)
            ->orWhere('user_id', $teacher->id)
            ->whereExists(function ($query) {
                $query
                    ->selectRaw(1)
                    ->from('member_course_details')
                    ->whereColumn('member_course_details.id', 'cancel_requests.class_id');
            });

        $filtered_cancel_requests = [];
        foreach ($cancel_requests->get() as $cancel_request) {
            $session = MemberCourseDetails::select('teacher_id', 'teacher_date', 'teacher_time')->find($cancel_request->class_id);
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
                        $cairoDateTime = $londonDateTime->setTimezone(teacher_tz($cancel_request->to_user));
                    } else {
                        $cairoDateTime = $londonDateTime->setTimezone(teacher_tz($cancel_request->user_id));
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
                    "from_date" => $session->teacher_date,
                    "from_time" => $session->teacher_time,
                    "session_date" => $date,
                    "session_time" => $time,
                    "message" => $cancel_request->message,
                    "seen" => $cancel_request->seen,
                ];
            }
        }

        $salary_data = $this->salaryCoursesData($teacher);
        $data = [
            "subscription" => [
                'estimated_salary' => $salary_data[0],
                'salary_til_now' => $salary_data[1],
                'fines' => $salary_data[2],
                'total_hours' => $salary_data[3],
                'remaining_hours' => $salary_data[4],
                'finished_hours' => $salary_data[5],
            ],
            "classes" => $classes,
            "cancel_requests" => $filtered_cancel_requests,
        ];

        return $this->sendResponse($data);
    }

    private function salaryCoursesData(Teacher $teacher)
    {
        $setting = Setting::select('start_date', 'end_date')->first();
        $currentMonth = date('m');
        $currentYear = date('Y');
        if ($setting->start_date > $setting->end_date && $setting->end_date != 0) {
            $start_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->start_date);
            $end_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth + 1, $setting->end_date);
        } else {
            if ($setting->end_date == '0') {
                $lastDayOfMonth = date('t');
                $start_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->start_date);
                $end_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $lastDayOfMonth);
            } else {
                $start_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->start_date);
                $end_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->end_date);
            }
        }
        $month_sessions = $teacher->member_course_datails()
            ->whereIn('class_status', [1, 2, 5])
            ->whereDate('teacher_date', '>=', $start_date)
            ->whereDate('teacher_date', '<=', $end_date)
            ->leftJoin('groups', 'member_course_details.group_id', '=', 'groups.id')
            ->select('member_course_details.*', 'groups.t_hour_rate as hour_rate')
            ->get();

        $estimated_salary = 0;
        $salary_til_now = 0;
        $fines = 0;

        $t_hour_rate = $teacher->hour_rate;

        $total_hours = 0;
        $remaining_hours = 0;
        $taken_hours = 0;


        foreach ($month_sessions as $session) {


            $duration = $session->duration / 60;
            $total_hours += $duration;
            if (in_array($session->status, [4, 8])) {
                if (!is_null($session->group_id)) {
                    if (is_null($session->price)) {
                        $hour_rate = $t_hour_rate;
                    }
                } else {
                    $hour_rate = $t_hour_rate;
                }
                if (is_null($session->group_id) and !is_null($session->price)) {
                    $salary_til_now += $session->price;
                    $estimated_salary += $session->price;
                } else {
                    if ($session->accounting_statement == 1) {
                        $salary_til_now += $hour_rate * $duration;
                        $estimated_salary += $hour_rate * $duration;
                    } else if ($session->accounting_statement == 2) {
                        $courses = MemberCourse::where([['parent_id', $session->parent_id], ['family_member_id', $session->student_id]])->whereIn('status', [1, 2, 5]);
                        if ($courses->count() > 0) {
                            $salary_til_now += $hour_rate * $duration;
                            $estimated_salary += $hour_rate * $duration;
                        }
                    }
                }

                $taken_hours += $duration;
            } else if (in_array($session->status, [1, 2, 10])) {
                if (!is_null($session->group_id)) {
                    $hour_rate = $session->hour_rate;
                } else {
                    $hour_rate = $t_hour_rate;
                }
                $remaining_hours += $duration;
                $estimated_salary += $hour_rate * $duration;
            } else if ($session->status == 3) {
                $fines += $teacher->fine_per_hour;
                $salary_til_now -= $teacher->fine_per_hour;
                $estimated_salary -= $teacher->fine_per_hour;
            }
        }
        return [$estimated_salary, $salary_til_now, $fines, $total_hours, $remaining_hours, $taken_hours];
    }

    public function filter(Request $request)
    {
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'date_format:Y-m-d H:i'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
        }

        $start_datetime = $request->date;
        $end_datetime = $request->end_date;

        $minDatetime = min($start_datetime, $end_datetime);
        $maxDatetime = max($start_datetime, $end_datetime);

        $classes = [];

        if (!is_null($request->end_date) && $request->end_date !== '') {
            $classes_data = MemberCourseDetails::where('teacher_id', $request->teacher_id)
                ->whereIn('class_status', ['1', '2', '5'])
                ->whereBetween(DB::raw("CONCAT(teacher_date, ' ', teacher_time)"), [$minDatetime, $maxDatetime])
                ->orderBy('teacher_time')
                ->get();
        } else {
            $classes_data = MemberCourseDetails::where('teacher_id', $request->teacher_id)
                ->whereIn('class_status', ['1', '2', '5'])
                ->where("teacher_date", explode(" ", $request->date)[0])
                ->orderBy('teacher_time')
                ->get();
        }

        foreach ($classes_data as $class) {
            $students = [];
            if (!is_null($class->group_id)) {
                $students_data = FamilyMembers::select('id', 'name')->whereIn('id', array_keys($class->group->students))->get();
                foreach ($students_data as $student) {
                    $students[] = [
                        "id" => $student->id,
                        "name" => $student->name,
                    ];
                }
            }

            $classes[] = [
                "id" => $class->id,
                "status" => $class->status,
                "class_date" => $class->teacher_date,
                "class_time" => $class->teacher_time,
                "class_duration" => $class->duration,
                "image" => $class->parent->image ?? "https://ui-avatars.com/api/?name=" . join("+", explode(" ", parent_name($class->parent_id))) . "&background=random&rounded=true&bold=true&uppercase=true",
                "type" => $class->type,
                "s_start_at" => $class->s_start_at,
                "t_start_at" => $class->t_start_at,
                "course_name" => course_name($class->active_course_id),
                "student_name" => is_null($class->group_id) ? student_name($class->student_id) : $class->group->name,
                "teacher_name" => teacher_name(!is_null($class->teacher_id) ? $class->teacher_id : null), // ->
                "students" => $students,
                "link" => route("student.session.classRoom", [base64_encode($class->id), 2])
            ];
        }

        usort($classes, function ($a, $b) {
            return strcmp($a['class_time'], $b['class_time']);
        });

        return $this->sendResponse($classes);
    }

    public function endClass(Request $request)
    {
        DB::beginTransaction();

        try {
            $teacher = $this->validation($request, [
                'class_id' => 'required|numeric',
                'homework' => 'required|string',
                'summary' => 'required|string',
                'notes' => 'nullable|string',
                'files' => 'nullable|array|min:1',
                'files.*' => 'nullable|file|mimes:jpeg,png,pdf|max:2048',
                'attendance' => 'nullable|array|min:1',
                'attendance.*' => 'nullable|numeric',
            ]);

            if (!($teacher instanceof Teacher)) {
                return $teacher;
            }

            $filename = '';

            $files = $request->file('files');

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
                        return $this->sendResponse(["message" => "Problem with uploading files, try again later", "error" => $e], 500);
                    }
                }
            }

            $session = MemberCourseDetails::find($request->class_id);

            if (is_null($session)) {
                return $this->sendResponse(["message" => "Session not found"], 404);
            }

            $session->update([
                'status' => '8',
                'homework' => $request->homework,
                'summary' => $request->summary,
                'note' => $request->notes,
                'files' => $filename,
            ]);

            if ($session->type == 3) {
                GroupSessions::where('session_id', $session->id)
                    ->update([
                        'status' => DB::raw("CASE WHEN student_id IN (" . implode(',', $request->attendance) . ") THEN 8 ELSE 4 END")
                    ],);
            }

            $this->sendClassUpdateByAllMethods($request->class_id, "5", attendance: $request->attendance);

            if ($session->type == "1") {
                $total_course__sessions = MemberCourseDetails::where('member_course_id', $session->member_course_id)->orderBy('student_date', 'ASC')->get();
                $last_session = $total_course__sessions->last();
                // $student = Student::where('course_type', 2)->first();
                $student = $session->parent;
                $distinct_course_ids = MemberCourse::select('id')->where('parent_id', $student->id)->where('status', '!=', '5')->pluck('id');
                $course_member_ids = [];
                foreach ($distinct_course_ids as $course_id) {
                    $first_id = MemberCourseDetails::where('member_course_id', $course_id)
                        ->orderBy('id')
                        ->value('id');
                    $course_member_ids[] = $first_id;
                }

                $total = 0;
                $remin = 0;
                foreach ($distinct_course_ids as $distinct_course_id) {
                    $total += $this->collect_hours($distinct_course_id);
                }
                $remin = $student->total_hour - $total;
                $distinct_courses = MemberCourseDetails::where('parent_id', $student->id)->get();

                if ($student->course_type == 2) {
                    $distinct_courses = MemberCourseDetails::where('parent_id', $student->id)->get();
                    foreach ($distinct_courses as $distinct_course) {
                        if ($distinct_course->status == 1) {
                            if ($distinct_course->duration > $remin * 60) {
                                $distinct_course->update([
                                    'duration' => $remin * 60,
                                ]);
                            }
                        }
                    }
                    if ($student->total_hour == $total) {
                        foreach ($course_member_ids as $studented) {
                            $this->renew_courseS($studented);
                        }

                        foreach ($distinct_courses as $distinct_course) {
                            if ($distinct_course->status != 8 && $distinct_course->status != 4 && $distinct_course->status != 3 && $distinct_course->status != 5) {
                                $distinct_course->forceDelete();
                            }
                        }
                    }
                }
                if ($last_session->id == $request->class_id && $last_session->type == "1") {
                    $this->renew_course($request->class_id);
                }
            }

            DB::commit();
            return $this->sendResponse([
                'message' => 'Submitted successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendResponse([
                'message' => 'Something went wrong, please try again',
                'error' => $e,
            ], 500);
        }
    }

    public function absentClass(Request $request)
    {
        try {
            DB::beginTransaction();
            $teacher = $this->validation($request, [
                'class_id' => 'required|numeric',
                'note' => 'nullable|string',
                'video' => 'nullable|mimetypes:video/mp4|max:10480',
            ], [
                'video.mimetypes' => 'The uploaded file must be in MP4 format.',
                'video.max' => 'The video file size must not exceed 10 MB.',
            ]);

            if (!($teacher instanceof Teacher)) {
                return $teacher;
            }

            $session = MemberCourseDetails::select('id', 'parent_id', 'student_id')->find($request->class_id);

            if (is_null($session)) {
                return $this->sendResponse(["message" => "Session not found"], 404);
            }

            $filename = null;

            if ($request->hasFile('video')) {
                $files = $request->file('video');
                $filename = $this->uploadFile($files, 'uploads');
            }

            $session->update([
                'status' => '4',
                'note' => $request->note,
                'files' => $filename,
            ]);

            $this->sendClassUpdateByAllMethods($request->class_id, "4");

            DB::commit();
            return $this->sendResponse([
                'message' => 'Marked as absent successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendResponse([
                'message' => 'Something is error, try again',
            ], 500);
        }
    }

    public function cancelRequest(Request $request)
    {
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
            'class_id' => ['required', 'numeric'],
            'type' => ['required', 'in:1,2'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
        }

        $timezone = $teacher->timezone;
        if ($request->type == '1') {
            // auto-makeup

            $session = MemberCourseDetails::select('type', 'parent_id')->find($request->class_id);
            if ($session->type == "2") {
                return $this->sendResponse([
                    'message'   => "Can't makeup for Trials",
                ], 403);
            }

            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $teacher->id,
                'to_user' => $session->parent_id,
                'status' => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                'timezone' => $timezone,
                "user_type" => '2', # 1-> student # 2-> teacher

            ]);

            $this->sendClassUpdateByAllMethods($request->class_id, "9");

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


            $session = MemberCourseDetails::select('parent_id', 'duration')->find($request->class_id);


            $default_courses = [];

            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $session->teacher_id)
                ->where('id', '!=', $session->id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time", $timezone);
            $duration = $session->duration;

            $result = checkAvailablitiyTeacher($datetime->format("Y-m-d H:i"), $duration, $default_courses, $check_sessions);


            if (!$result[0]) {
                return $this->sendResponse([
                    'message' => 'Teacher is not available at this time'
                ], 409);
            }

            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $teacher->id,
                'to_user' => $session->parent_id,
                'status' => '0',
                "type" => '2', # 2->is reschedual ## 1-> makup
                'date' => $date,
                'time' => $time,
                'timezone' => $timezone,
                "user_type" => '2', # 1-> student # 2-> teacher

            ]);

            $this->sendClassUpdateByAllMethods($request->class_id, "9", $date, $time);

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
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
            'requests_ids' => ['required', 'array'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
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
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
            'request_id' => ['required', 'numeric'],
            'action' => ['required', 'numeric', 'in:1,2'],
            'message' => ['nullable', 'string'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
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

                $this->sendClassUpdateByAllMethods($session_id, "7");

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

                $this->sendClassUpdateByAllMethods($session_id, "3", $newdate, $newtime);

                MemberCourseDetails::find($session_id)->update([
                    'status'            => $cancelBy,
                ]);

                $this->setReschedualMethod($session_id, $newdate, $newtime);
                $cancel_request->update([
                    'status' => '1'
                ]);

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
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
        }

        $notifications_data = UserNotifay::where([['user_id', $teacher->id], ['user_type', '2']])->whereIn("type", [2, 3])->orderBy("created_at", "DESC")->get();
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
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
            'notifications_ids' => ['required', 'array'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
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

    public function getSchedule(Request $request)
    {
        $teacher = $this->validation($request, [
            'teacher_id' => ['required', 'numeric'],
        ]);

        if (!($teacher instanceof Teacher)) {
            return $teacher;
        }

        $arry_of_days = collect(['Sat' => [], 'Sun' => [], 'Mon' => [], 'Tue' => [], 'Wed' => [], 'Thu' => [], 'Fri' => []]);
        $arry = array('Sat' => [], 'Sun' => [], 'Mon' => [], 'Tue' => [], 'Wed' => [], 'Thu' => [], 'Fri' => []);

        $member_courses = $teacher->member_courses()->whereIn("status", [1, 2])->get();
        $teacher_tz = $teacher->timezone;
        foreach ($member_courses as $member_course) {
            $schedule = $member_course->schedule;
            $schedule = json_decode($schedule);
            foreach ($schedule as $sched) {
                foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                    if ($sched->value == $arry_of_day) {
                        $timeParts = explode(':', $sched->time);
                        $currentDate = Carbon::now($member_course->parent->timezone); // Current date and time
                        $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                        $currentDate->setTimezone($teacher_tz);
                        $formattedTime = $currentDate->format('h:i A');

                        $newIndex = $this->convertTimeAndGetDayIndex($sched->time, day_name(day_name_fun($sched->value)), $member_course->parent->timezone, $teacher_tz);

                        $new_data = array(
                            'course_name' => $member_course->course->name,
                            'student_name' => student_name($member_course->family_member_id),
                            'teacher_name' => teacher_name($member_course->teacher_id),
                            'class_time' => $formattedTime,
                            'class_duration' => $sched->duration,
                            'type' => 1,
                        );
                        $arry[day_name($newIndex, "short")][] = $new_data;
                    }
                }
            }
        }

        $groups = Group::where("teacher_id", $teacher->id)->get();
        foreach ($groups as $group) {
            $schedule = $group->schedule;
            $schedule = json_decode($schedule);
            $students = [];
            $students_data = FamilyMembers::select('id', 'name')->whereIn('id', array_keys($group->students))->get();
            foreach ($students_data as $student) {
                $students[] = [
                    "id" => $student->id,
                    "name" => $student->name,
                ];
            }
            foreach ($schedule as $sched) {
                foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                    if ($sched->value == $arry_of_day) {
                        $timeParts = explode(':', $sched->time);
                        $currentDate = Carbon::now($teacher_tz);
                        $currentDate->setTime($timeParts[0], $timeParts[1], 0);
                        $formattedTime = $currentDate->format('H:i');

                        $new_data = array(
                            'course_name' => course_name($group->course_id),
                            'teacher_name' => teacher_name($group->teacher_id),
                            'class_time' => $formattedTime,
                            'class_duration' => $sched->duration,
                            'students' => $students,
                            'type' => 2,
                        );
                        $arry[$arry_of_day][] = $new_data;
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
