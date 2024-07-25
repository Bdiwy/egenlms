<?php

namespace App\Http\Controllers\Management;

use App\Models\DefaultMemberCourse;
use App\Models\Setting;
use App\Models\StudentProgress;
use Auth;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Class_queue;
use App\Models\MemberCourse;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use App\Models\Cancel_request;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CancelrequestController extends Controller
{

    /*
    *
    * - status      => 0 -> pending # 1-> accepted # 2-> rejected
    * - type        => 1 ->auto makup # 2-> resqudual
    * - user_type   => 1-> student # 2-> teacher
    *
    */
    public function index()
    {
        $queues = Cancel_request::orderBy('status')->paginate(150);
        return view('management.views.cancelrequest.index', compact('queues'));
    }

    public function indexRport()
    {
        $queues = StudentProgress::orderBy('seen')->paginate(150);
        return view('management.views.cancelrequest.indexReport', compact('queues'));
    }

    public function generatePDF($data)
    {
        // Set up Dompdf options
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $system_details = system_details();
//        $fullPath = asset('storage/' . $system_details->logo);
        // HTML content for the PDF
        $html = '
              <!DOCTYPE html>
              <html lang="en">
            <head>
                     <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Student Report</title>
               <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f4;
                    margin: 0;
                    padding: 0;
                }
                .container {
                    width: 80%;
                    margin: 2px auto;
                    background: #fff;
                    padding: 2px;
                    border-radius: 2px;
                    box-shadow: 0 0 2px rgba(0, 0, 0, 0.1);
                }
                header {
                    text-align: center;
                    padding-bottom: 2px;
                    border-bottom: 1px solid #ddd;
                }
                header img {
                    max-width: 100px;
                }
                header h1 {
                    margin: 0;
                }
                .student-info, .report-content {
                    display: flex;
                    flex-wrap: wrap;
                    margin: 2px 0;
                }
                .student-info div, .report-content div {
                    flex: 1 1 20%;
                    padding: 2px;
                }
                .report-section {
                    margin-bottom: 2px;
                }
                .report-section h4 {
                    border-bottom: 1px solid #007BFF;
                    padding-bottom: 2px;
                    margin-bottom: 2px;
                }
                .achievements, .learning-objectives, .additional-support {
                    padding-left: 20px;
                }
            </style>
            </head>
            <body>

        <div class="container">
            <header>
                        <h5>' . htmlspecialchars($data['company_name']) . '</h5>
                    <h1>Student Report</h1>

            </header>
            <div class="student-info">
                <div><strong>Student Name:</strong> ' . htmlspecialchars($data['student_name']) . '</div>
                <div><strong>Teacher Name:</strong>  ' . htmlspecialchars($data['teacher_name']) . '</div>
                <div><strong>Month:</strong> ' . htmlspecialchars($data['month']) . '</div>
                <div><strong>Age:</strong> ' . htmlspecialchars($data['age']) . '</div>
            </div>

            <div class="report-content">
                <div class="report-section">
                    <h4>Course Name: ' . htmlspecialchars($data['course_name']) . '</h4>
                </div>
                <div class="report-section">
                    <h4>Achievements</h4>
                    <div class="achievements">
                        <ul>
                            <li>' . htmlspecialchars($data['achievements']) . '</li>
                        </ul>
                    </div>
                </div>
                <div class="report-section">
                    <h4>Learning Progress</h4>
                    <p>' . htmlspecialchars($data['learning_progress']) . '</p>
                </div>
                <div class="report-section">
                    <h4>Focus</h4>
                    <p> ' . htmlspecialchars($data['focus']) . '</p>
                </div>
                <div class="report-section">
                    <h4>Learning Objectives</h4>
                    <div class="learning-objectives">
                        <ul>
                            <li> ' . htmlspecialchars($data['learning_objectives']) . '</li>
                        </ul>
                    </div>
                </div>
                <div class="report-section">
                    <h4>Additional Support</h4>
                    <div class="additional-support">
                        <ul>
                            <li>' . htmlspecialchars($data['additional_support']) . '</li>
                        </ul>
                    </div>
                </div>
                <div class="report-section">
                    <h4>Punctuality</h4>
                    <p> ' . htmlspecialchars($data['punctuality']) . '</p>
                </div>
                <div class="report-section">
                    <h4>Homework Completion</h4>
                    <p>' . htmlspecialchars($data['homework_completion']) . '</p>
                </div>
            </div>
        </div>
        </body>
            </html>
            ';

        // Load HTML content into Dompdf
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the PDF
        $dompdf->render();

        // Output the generated PDF to a variable
        $output = $dompdf->output();

        // Define the file name and path
        $fileName = 'report' . time() . '.pdf';
        $filePath = 'public/reports/' . $fileName;

        // Store the file in the storage directory
        Storage::put($filePath, $output);

        // Get the URL to the stored file
        $fileUrl = Storage::url($filePath);

        // Prepend the domain to the URL
        $fullUrl = config('app.url') . $fileUrl;

        // Return the full URL
        return $fullUrl;
        // Return the file path of the generated PDF

    }

    public function approve_report_quest(Request $request)
    {
        $id = $request->id;
        $cancelr = StudentProgress::find($id);
        $setting = system_details();
        $data = [
            'student_name' => $cancelr->student_name,
            'company_name' => $setting->company_name,
            'logo' => $setting->logo,
            'month' => $cancelr->month,
            'age' => $cancelr->age,
            'course_name' => $cancelr->course_name,
            'focus' => $cancelr->focus,
            'learning_progress' => $cancelr->learning_progress,
            'achievements' => $cancelr->achievements,
            'teacher_name' => teacher_name($cancelr->teacher_id),
            'homework_completion' => $cancelr->homework_completion,
            'punctuality' => $cancelr->punctuality,
            'additional_support' => $cancelr->additional_support,
            'learning_objectives' => $cancelr->learning_objectives,

        ];

        $filePath = $this->generatePDF($data);

        if ($request->typo == '1') {
            // is approve
            $cancelr->update(['seen' => '1']);
            $this->sendReport($cancelr, $filePath);  // student
            return response()->json(["status" => '1', "msg" => "Update successfully"]);
        } else {
            // is rejected
            $cancelr->update(['seen' => '2', 'message' => $request->message]);
            return response()->json(["status" => '1', "msg" => "Reject request successfully"]);
        }
    }

    public function approve_request(Request $request)
    {
        $id = $request->id;
        $cancelr = Cancel_request::find($id);
        $sessionID = $cancelr->class_id;
        $sender_type = $cancelr->type;
        if ($request->typo == '1') {
            // is approve
            if ($cancelr->type == '1') {
                // it is Automakup

                $sessionID = $cancelr->class_id;

                if (
                    $cancelr->user_type == '1'
                ) {
                    $cancelBy = '6';
                } else if ($cancelr->user_type == '2') {
                    $cancelBy = '5';
                }

                MemberCourseDetails::find($sessionID)->update([
                    'status' => $cancelBy,
                ]);
                $session_cancel = MemberCourseDetails::find($sessionID);
                $course_cancel = MemberCourse::find($session_cancel->member_course_id);
                $course_cancel->update(['count_cancel' => $course_cancel->count_cancel + 1]);
                $this->automackeupMethod($sessionID);

                $cancelr->update([
                    'admin_id' => Auth::user()->id,
                    'status' => '1'
                ]);

                $this->sendClassUpdateByAllMethods($sessionID, "7", null, null, null, 0);  // student
                $this->sendClassUpdateByAllMethods($sessionID, "7", null, null, null, 1);  // teacher

                return response()->json([
                    "status" => '1',
                    "msg" => "Update successfully"
                ]);
            } elseif ($cancelr->type == '2') {
                // it is rechedual

                if (
                    $cancelr->user_type == '1'
                ) {
                    // student
                    $cancelBy = '6';
                } else if ($cancelr->user_type == '2') {
                    // teacher
                    $cancelBy = '5';
                }

                $newdate = date(
                    'Y-m-d',
                    strtotime("$cancelr->date")
                );
                $newtime = date(
                    'H:i:s',
                    strtotime("$cancelr->time")
                );

                $this->sendClassUpdateByAllMethods($sessionID, "3", $newdate, $newtime, null, 0);  // student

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
                $this->sendClassUpdateByAllMethods($sessionID, "3", $newdate, $newtime, null, 1);  // teacher

                MemberCourseDetails::find($sessionID)->update([
                    'status' => $cancelBy,
                ]);


                $this->setreschedualMethod($sessionID, $newdate, $newtime);
                $cancelr->update([
                    'admin_id' => Auth::user()->id,
                    'status' => '1' # 0 -> still open || 1 -> in progress || 2 -> close
                ]);


                return response()->json([
                    "status" => '1',
                    "msg" => "Update successfully"
                ]);
            } else {
                return response()->json([
                    "status" => '0',
                    "msg" => "Data entry wrong, refresh and try again",
                ]);
            }
        } else {
            // is rejected
            $this->sendClassUpdateByAllMethods($sessionID, "8", null, null, null, $sender_type == 1 ? 0 : 1);  // student
            $cancelr->update([
                'admin_id' => Auth::user()->id,
                'status' => '2', # 0 -> still open || 1 -> in progress || 2 -> close
                'message' => $request->message
            ]);
            return response()->json([
                "status" => '1',
                "msg" => "Reject request successfully",
            ]);
        }
    }


    public function automackeupMethod($sessionID)
    {
        $sourse__id_session = MemberCourseDetails::select('active_course_id', 'id', 'teacher_time', 'student_time', 'class_status', 'student_id', 'teacher_id', 'parent_id', 'member_course_id', 'duration')->find($sessionID);
        $memebr_course__id = $sourse__id_session->member_course_id; # get course id to select all courses

        $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->orderBy('student_date', 'ASC')->get();

        $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->parent_id)->first();
        $sendToGroupParent = $parentData->group_id;
        $sendTonumberParent = $parentData->phone;
        $studentName = student_name($sourse__id_session->student_id);
        $studentTime = date('h:i A', strtotime($sourse__id_session->student_time));
        // ***
        $messageParent = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be *made up at the end-of-course*\n\njazakallah khayrn";


        $teacherDate = Teacher::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->teacher_id)->first();
        $sendToGroupTeacher = $teacherDate->group_id;
        $sendToPhoneTeacher = $teacherDate->phone;
        $teacherTime = date('h:i A', strtotime($sourse__id_session->teacher_time));

        $messageTeacher = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$teacherTime* is marked as canceled it will be made up at the end-of-course\n\njazakallah khayrn";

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

            $parent_tz = parent_tz($parentData->id); # get parent tz from DB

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

            $system_tz = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)

            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where([['teacher_id', $teacherDate->id], ['member_course_id', '!=', $sourse__id_session->member_course_id]])
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $teacherDate->id)
                ->where('id', '!=', $sourse__id_session->id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $result = checkAvailablitiyTeacher($teacher_time, $sourse__id_session->duration, $default_courses, $check_sessions);

            if ($result[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id'] = $sourse__id_session->parent_id;
                $classesinputs['student_id'] = $sourse__id_session->student_id;
                $classesinputs['teacher_id'] = $sourse__id_session->teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = $targetDay;
                $classesinputs['duration'] = $next_schedual__duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from'] = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status'] = 11; # Status of payment (course status)
                $classesinputs['class_status'] = $sourse__id_session->class_status;
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id'] = $memebr_course__id;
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

            $parent_tz = parent_tz($parentData->id); # get parent tz from DB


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
            $system_tz = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)

            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where([['teacher_id', $teacherDate->id], ['member_course_id', '!=', $sourse__id_session->member_course_id]])
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $teacherDate->id)
                ->where('id', '!=', $sourse__id_session->id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $result = checkAvailablitiyTeacher($teacher_time, $sourse__id_session->duration, $default_courses, $check_sessions);

            if ($result[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id'] = $sourse__id_session->parent_id;
                $classesinputs['student_id'] = $sourse__id_session->student_id;
                $classesinputs['teacher_id'] = $sourse__id_session->teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = $targetDay;
                $classesinputs['duration'] = $next_schedual__duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from'] = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status'] = 11; # Status of payment (course status)
                $classesinputs['class_status'] = $sourse__id_session->class_status;
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id'] = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        }


        // send message two times for parent and teacher
        $this->whatsappSender(["$sendToGroupParent", "$sendTonumberParent"], "$messageParent");
        $this->whatsappSender(["$sendToGroupTeacher", "$sendToPhoneTeacher"], "$messageTeacher");
    }

    public function setreschedualMethod($sessionID, $newdate, $newtime)
    {
        // no make-up it is reschdual
        $classDetails = MemberCourseDetails::select('student_id', 'duration', 'parent_id', 'teacher_id', 'teacher_time', 'teacher_date', 'student_time', 'student_date', 'member_course_id')->find($sessionID);

        $parentData = Student::select('timezone', 'phone', 'group_id')->find($classDetails->parent_id);
        $sendToGroupParent = $parentData->group_id;
        $sendTonumberParent = $parentData->phone;

        $teacherDate = Teacher::select('timezone', 'phone', 'group_id')->find($classDetails->teacher_id);
        $sendToGroupTeacher = $teacherDate->group_id;
        $sendToPhoneTeacher = $teacherDate->phone;


        $date = date("Y-m-d", strtotime($newdate));
        $time = date("H:i", strtotime($newtime));

        $teacher_tz = $teacherDate->timezone; # get tz from DB
        $parent_tz = $parentData->timezone; # get parent tz from DB
        $system_tz = system_tz(); # get system tz from DB

        $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

        $duration = $classDetails->duration;
        $teacher_id = $classDetails->teacher_id;

        $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
            ->where([['teacher_id', $teacher_id], ['member_course_id', '!=', $classDetails->member_course_id]])
            ->whereHas('member_course', function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            })
            ->get();
        $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
            ->where('teacher_id', $teacher_id)
            ->where('id', '!=', $classDetails->id)
            ->whereIn('class_status', ['0', '1', '2', '3'])
            ->get();

        $result = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $check_sessions);

        if ($result[0]) {
            $newClass = MemberCourseDetails::find($sessionID)->replicate();

            // MemberCourseDetails::find($request->class_id)->update([
            $newClass->admin_date = date('Y-m-d', strtotime($system_time));
            $newClass->student_date = $student_time;
            $newClass->teacher_date = date('Y-m-d', strtotime($teacher_time));
            $newClass->admin_time = date('H:i', strtotime($system_time));
            $newClass->student_time = $student_time;
            $newClass->teacher_time = date('H:i', strtotime($teacher_time));
            $newClass->t_start_at = null;
            $newClass->s_start_at = null;
            $newClass->reschedual_from = $sessionID;
            $newClass->status = '1';
            $newClass->re_status = "9";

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
        $this->whatsappSender(["$sendToGroupParent", "$sendTonumberParent"], "$messageParent");
        $this->whatsappSender(["$sendToGroupTeacher", "$sendToPhoneTeacher"], "$messageTeacher");
    }
}
