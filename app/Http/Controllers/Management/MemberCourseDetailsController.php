<?php

namespace App\Http\Controllers\Management;

use App\Exports\ClassesExport;
use App\Exports\CourseExport;
use App\Models\CourseChange;
use App\Models\DefaultMemberCourse;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use notify;
use DateTime;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Language;
use Carbon\CarbonPeriod;
use App\Models\Class_queue;
use Illuminate\Support\Str;
use App\Models\MemberCourse;
use App\Traits\CheckInvoice;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\passwordsUpdate;
use App\Models\Whatsapp_sender;
use App\Models\Stopstudent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Management\MemberCourseController;

use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use App\Http\Controllers\Teacher\HomeController;
use App\Models\GroupSessions;

class MemberCourseDetailsController extends Controller
{
    use CheckInvoice;

    public $dynamicArrays = array();
    private $resources = 'member_course_details';
    private $resource = [
        'route' => 'management.members.member_course_details',
        'view' => "member_course_details",
        'icon' => "user-secret",
        'title' => "Member Course Details",
        'action' => "",
        'header' => "Member Course Details"
    ];
    public function exportclass($id)
    {
        return Excel::download(new ClassesExport($id), 'classes.xlsx');
    }
    public function reversActions(Request $request)
    {

        $data = MemberCourseDetails::find($request->id)->update(
            [
                'status' => '1',
                'summary' => NULL,
                'homework' => NULL,
                'note' => NULL,
                'files' => NULL,
                's_start_at' => Null,
                't_start_at' => Null,
                'teacher_url' => Null,
                'student_url' => Null,
                'meeting_no' => Null,
                'room_code' => Null,
                'session_records' => Null,
            ]
        );

        // return redirect()->back();
        if ($data) {
            $session = MemberCourseDetails::find($request->id);
            if ($session->type == 3) {
                $session->groupSessions()->update(["status" => "1", 's_start_at' => Null]);
            }
            MemberCourseDetails::where('reschedual_from', $request->id)->forcedelete();
            return response()->json([
                'msg' => "Reversed successfully",
                'status' => 1
            ], 200);
        } else {
            return response()->json([
                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function update(Request $request, $user_id, $student_id, $course_member_id, $member_course_details_id)
    {

        // $request->all();
        $request->validate([
            'time' => 'required',
            'duration' => 'required|numeric',
            'date' => 'required|date|after:yesterday',
        ]);
        $parent = Student::find($user_id);
        $member_course = MemberCourse::find($course_member_id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        // $course_member = MemberCourse::find($course_member_id);
        $date = Carbon::createFromFormat('Y-m-d', $request['date'])->format('Y-m-d r');
        $first_section = explode(',', $date);
        $date = explode(' ', $first_section[0]);
        $new_date = $date[0];
        $new_name = $date[1];
        $schedual_item['date'] = $new_date;
        $schedual_item['time'] = $request->time;
        $schedual_item['day'] = $new_name;
        $schedual_item['duration'] = $request->duration;
        $total_old_member_course_duration = 0;

        $total_member_course_duration = $request->duration;
        foreach ($member_course->member_course_details as $member_course_detail) {


            if ($member_course_detail->id != $member_course_details_id) {
                // $total_member_course_duration +=$member_course_detail->duration;
                $total_old_member_course_duration += $member_course_detail->duration;
            } else {
                // $total_member_course_duration+=$member_course_detail->duration;
            }
        }

        $request_suggested_total_hours = $member_course->total_hours;

        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;

        // return $total_old_member_course_duration;
        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);
        // validation for total_member_course_hours
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            if ($parent_member_course->id != $course_member_id) {
                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
            }
        }
        // return $total_used_hours_of_parent_member_courses;
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
            // validation false
            // return 'here';
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        // if(($total_member_course_hours + $total_unused_hours_of_parent_member_courses) > $parent_total_hours)
        // {
        //     // validation false
        //     // return 'here';
        //     session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
        //     return back()->withInput();
        // }

        $total_member_course_hours;
        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;


        $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
        $date = date("Y-m-d", strtotime($schedual_item['date']));
        $time = date("H:i", strtotime($schedual_item['time']));
        $date_time = date('Y-m-d H:i:s', strtotime("$date $time"));
        $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
        $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
        $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
        $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date, 'UTC');
        $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
        $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
        // check teacher doesn't have any active trial same time
        $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
            ->where('family_member_id', '!=', $student_id)
            ->where('status', 1)
            ->get();
        foreach ($teacherMemberCourses as $teacherMemberCourse) {
            foreach ($teacherMemberCourse->member_course_details as $tecMemberCourses) {
                $teacherMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$tecMemberCourses->date $tecMemberCourses->time"));
                $teacherMemberCoursesStart = $this->convertTimeToUTCzone($teacherMemberCoursesStart, 'UTC');
                $teacherMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $teacherMemberCoursesStart, 'UTC');
                $teacherMemberCoursesEnd = Carbon::parse($teacherMemberCoursesStart)->addMinutes($tecMemberCourses['duration']);
                $teacherMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesStart, 'UTC');
                $teacherMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesEnd, 'UTC');
                if (
                    (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)))
                    ||
                    (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                ) {
                    continue;
                } else {
                    $check['$MemberCourseStart'] = $MemberCourseStart;
                    $check['$MemberCourseEnd'] = $MemberCourseEnd;
                    $check['$teacherMemberCourseDateTimeStart'] = $teacherMemberCourseDateTimeStart;
                    $check['$teacherMemberCourseDateTimeEnd'] = $teacherMemberCourseDateTimeEnd;
                    $check['1st'] = (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)));
                    $check['2nd'] = (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                    session()->flash('danger', 'Teacher has another session in this time');
                    return back()->withInput();
                }
            }
        }

        $memberMemberCourses = MemberCourse::where('family_member_id', $student_id)
            ->where('course_id', '!=', $member_course->course_id)
            ->where('status', 1)
            ->get();
        foreach ($memberMemberCourses as $memberMemberCourse) {
            foreach ($memberMemberCourse->member_course_details as $memMemberCourse) {
                $studentMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$memMemberCourse->date $memMemberCourse->time"));
                $studentMemberCoursesStart = $this->convertTimeToUTCzone($studentMemberCoursesStart, 'UTC');
                $studentMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $studentMemberCoursesStart, 'UTC');
                $studentMemberCoursesEnd = Carbon::parse($studentMemberCoursesStart)->addMinutes($memMemberCourse['duration']);
                $StudentMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesStart, 'UTC');
                $StudentMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesEnd, 'UTC');


                if ($memMemberCourse->id != $member_course_details_id) {
                    if (
                        (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
                        ||
                        (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                    ) {
                        continue;
                    } else {
                        $check['$MemberCourseStart'] = $MemberCourseStart;
                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                        $check['$StudentMemberCourseDateTimeStart'] = $StudentMemberCourseDateTimeStart;
                        $check['$StudentMemberCourseDateTimeEnd'] = $StudentMemberCourseDateTimeEnd;
                        $check['1st'] = (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)));
                        $check['2nd'] = (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                        session()->flash('danger', 'family member has another session in this time');
                        return back()->withInput();
                    }
                }
            }
        }


        // total_member_course_hours
        $member_course->update([
            'total_hours' => $total_member_course_hours,
            'price' => $total_member_course_price,

        ]);


        $member_course_detail = MemberCourseDetails::find($member_course_details_id);
        $member_course_detail->update([
            'date' => $schedual_item['date'],
            'time' => $schedual_item['time'],
            'duration' => $schedual_item['duration'],
            'day' => $schedual_item['day']
        ]);


        session()->flash('success', "Edit successfully");

        return redirect()->route('management.members.member_courses.show', [$user_id, $student_id, $course_member_id, $member_course_details_id]);
    }

    public function add_queueActions(Request $request)
    {

        $request->validate([
            'class_id' => 'required|numeric',
            'level' => 'required|numeric',
            'text' => 'required|string',

        ]);
        $admin = Auth::user()->id;
        $session_id = $request->class_id;
        $text = $request->text;
        $level = $request->level;
        $data = Class_queue::create([
            "user_id" => $admin,
            "class_id" => $session_id,
            "text" => $text,
            "level" => $level,
        ]);
        // $data = MemberCourseDetails::where('id', $request->id)->update(['status' => '1']);
        // return redirect()->back();
        if ($data) {
            return response()->json([
                'msg' => "Added successfully",
                'status' => 1
            ], 200);
        } else {
            return response()->json([
                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function show_member_course_details($id)
    {
        $data = MemberCourse::find($id);
        $student = Student::where('id', $data->parent_id)->first(); ///good
        $parent = Student::find($student->id);
        $FAMI_student = FamilyMembers::where('parent_id', $parent->id)->get();
        $id_student = [];
        foreach ($FAMI_student as $FAMI_studen) {
            $id_student[] = $FAMI_studen->id;
        }
        $data_shows = MemberCourse::with(['member_course_details' => function ($query) {
            $query->orderBy('student_date', 'ASC');
        }])->whereIn('status', [0, 1, 2])->whereIn('family_member_id', $id_student)->get();

        $sum = 0;
        $array_all = [];
        foreach ($data_shows as $distinct_course) {
            foreach ($distinct_course->member_course_details as $jgh) {
                $array_all[] = $jgh;
            }
        }
        $sumduration_attand_absent = 0;

        $array_ones = [];
        $dura = 0;
        $hours =
        $Duration = 0;
        $total_hpours_student = $data->total_hours * 60;
        foreach ($array_all as $arr_one) {

            if ($arr_one->status == 8 || $arr_one->status == 4) {
                $sumduration_attand_absent += $arr_one->duration;
            }
            if ($arr_one->student_id == $data->family_member_id) {
                $array_ones[] = $arr_one;
            }
        }
        ////////////////////////////////////// spicallo //////////////
        foreach ($array_ones as $to_all) {
            if ($Duration < $total_hpours_student) {
                $Duration += $to_all->duration;
            }
        }
        ///////////////////////////////////////////////////////////// good //////////////////////////
        $val = 0;
        $parent_hours_total = $student->total_hour; //8 * 60
        $total_duration_parent = $parent_hours_total * 60;
        $data->load(['member_course_details' => function ($query) {
            $query->orderBy('student_date', 'ASC');
        }]);
        $counter = 0;
        $counter_duration = 0;
        $mergedDetails = [];
        $addStatus1Row = true;
        /////////////////////////////////////////////////////////////l
        foreach ($data->member_course_details as $detail) {
            if ($detail->status != 1) {
                $counter += $detail->duration;
            }
            if ($detail->status == 8 || $detail->status == 4) {
                $dura += $detail->duration;
            }
            if ($val < $total_hpours_student || in_array($detail->status, [8, 5, 4, 3])) {
                $val += $detail->duration;
                $mergedDetails[] = $detail;
            } elseif ($sumduration_attand_absent < $total_duration_parent && $counter >= $total_hpours_student || in_array($detail->status, [8, 5, 4, 3,])) {
                if ($detail->status == 1) {
                    $mergedDetails[] = $detail;
                    $data->update(['update_hours' => $dura]);
                    break;
                }
            } else {
                $data->member_course_details->pop();
            }
        }
        $duration_student = $dura / 60;
        $new_price = $duration_student * $student->hour_rate;
        if ($data->status == 5) {
            $data->update([
                'update_hours' => $duration_student,
                'price' => $new_price,
            ]);
        }

        return view('management.views.member_course_details.show_course_details', compact('data', 'mergedDetails'));
    }

    public function mark_as_attend(Request $request)
    {

        try {
            //            DB::beginTransaction();
            if ($request->markAsAttend == '0') {
                $request->validate([
                    'class_id' => 'required|numeric',
                ]);
                MemberCourseDetails::find($request->class_id)->update(['status' => '8']);
            } else if ($request->markAsAttend == '1') {
                $request->validate([
                    'class_id' => 'required|numeric',
                    'homework' => 'required|string',
                    'summary' => 'required|string',
                ]);
                MemberCourseDetails::find($request->class_id)->update([
                    'status' => '8',
                    'homework' => $request->homework,
                    'summary' => $request->summary

                ]);
                $this->sendClassUpdateByAllMethods($request->class_id, "5", attendance: []);
            }
            $member_course_id = MemberCourseDetails::select('group_id', 'type', 'student_date', 'member_course_id', 'student_id', 'active_course_id', 'parent_id', 'id')->find($request->class_id);

            if (!is_null($member_course_id)) {
                if ($member_course_id->group_id != null && $member_course_id->type == 3) {

                    $member_course_id->groupSessions()->update(['status' => '8']);
                } else if ($member_course_id->type == "1") {
                    $parent_on = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)->orderBy('student_date', 'DESC')->first();
                    $last_session = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)
                        ->where('status', '1')
                        ->where('student_date', '>', $member_course_id->student_date)
                        ->orderBy('student_date', 'DESC')
                        ->get()
                        ->isEmpty();
                    $student = Student::find($parent_on->parent_id);
                    if ($student->course_type == 2) {
                        $distinct_course_ids = MemberCourse::select('id')
                            ->where('parent_id', $student->id)->whereIn('status', [1, 2])->pluck('id');
                        $course_member_ids = [];
                        foreach ($distinct_course_ids as $course_id) {
                            $first_id = MemberCourseDetails::where('member_course_id', $course_id)->first()->id;
                            $course_member_ids[] = $first_id;
                        }
                        $total = 0;
                        $remin = 0;
                        foreach ($distinct_course_ids as $distinct_course_id) {
                            $total += $this->collect_hours($distinct_course_id);
                        }
                        $remin = $student->total_hour - $total;
                        $distinct_courses = MemberCourseDetails::select('id', 'status')->where('parent_id', $student->id)->get();
                        foreach ($distinct_courses as $distinct_course) {
                            if ($distinct_course->status == 1) {
                                if ($distinct_course->duration > $remin * 60) {
                                    $distinct_course->update([
                                        'duration' => $remin * 60,
                                    ]);
                                }
                            }
                        }
                        if ($student->total_hour <= $total) {
                            $course_changes = [];
                            foreach ($course_member_ids as $studented) {
                                $this->renew_courseS($studented, $course_changes);
                            }
                            // Create one invoice only at the end of the loop
                            if (!empty($course_changes)) {
                                $parent = Student::select('invoice_payment_type', 'currency', 'fees', 'id')->find($member_course_id->parent_id);

                                if ($parent->invoice_payment_type == '1') {
                                    // It is automatic invoice
                                    $prfix = substr(system_details()->company_name, 0, 2);
                                    $serialNumber = $prfix . random_int(10000, 99999);
                                    while (Invoice::where('serial', $serialNumber)->exists()) {
                                        $serialNumber = $prfix . random_int(10000, 99999);
                                    }

                                    $new_invoice = new Invoice();
                                    $new_invoice->serial = $serialNumber;
                                    $new_invoice->price = array_sum(array_map(function ($id) {
                                        $course = MemberCourse::find($id);
                                        return $course->price;
                                    }, $course_changes)); // Sum the prices of all new courses
                                    $new_invoice->additional = 0;
                                    $new_invoice->discount = 0;
                                    $new_invoice->currency = $parent->currency;
                                    $new_invoice->fees = $parent->fees / 100;
                                    $new_invoice->status = 0;
                                    $new_invoice->due_date = date('Y-m-d', time());
                                    $new_invoice->parent_id = $parent->id;
                                    $new_invoice->member_course_id = $course_changes; // Assign the array of course IDs
                                    $new_invoice->save();

                                    // Update each new course with the invoice ID
                                    foreach ($course_changes as $course_id) {
                                        $new_course = MemberCourse::find($course_id);
                                        $new_course->has_invoice = $new_invoice->id;
                                        $new_course->save();
                                    }
                                }
                            }
                            foreach ($distinct_courses as $distinct_course) {
                                if ($distinct_course->status != 8 && $distinct_course->status != 4 && $distinct_course->status != 3 && $distinct_course->status != 5) {
                                    $distinct_course->forceDelete();
                                }
                            }

                        } else {
                            if ($parent_on->id == $request->class_id) {
                                $course_member = MemberCourse::with('invoice')->find($parent_on->member_course_id);
                                $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $parent_on->member_course_id)->sum('duration');
                                $max_course_duration = ($student->total_hour * 60) - $usedHours;
                                $parent = Student::find($parent_on->parent_id,);
                                $parent_hour_rate = $parent->hour_rate; # total parent hours
                                $course_type = $parent->course_type;
                                $total_hour_parent_duration = $parent->total_hour * 60;
                                $unseen_total_course_duration = 0;
                                $sechedual_json = json_decode($course_member->schedule, 'true');
                                $startDate = Carbon::createFromFormat('Y-m-d', $course_member['start_date']); # start date of course getting from user
                                $total_course_duration = 0;
                                $currentDate = $startDate->copy();
                                $dates = [];
                                $counter = 0;
                                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                                if ($course_type == "2") {
                                    // subscription
                                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                                }
                                while ($condition) {
                                    foreach ($sechedual_json as $item) {
                                        // Check if the value is present and matches the current day's English day name
                                        if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                                            if (!$item['time']) {
                                                session()->flash('danger', 'someting went wrong times field on schedual is missing');
                                                return back()->withInput();
                                            }

                                            if (!$item['duration']) {
                                                session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                                                return back()->withInput();
                                            }
                                            if ($course_type == "2") {
                                                if ($total_course_duration >= $max_course_duration) {
                                                    if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                                        $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                                        $dates[$counter]['duration'] = $remaining;
                                                        $unseen_total_course_duration += $remaining;
                                                    } else {
                                                        $unseen_total_course_duration += $item['duration'];
                                                        $dates[$counter]['duration'] = $item['duration'];
                                                    }
                                                } else {
                                                    if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                                        $remaining = $max_course_duration - $total_course_duration;
                                                        $dates[$counter]['duration'] = $remaining;
                                                        $total_course_duration += $remaining;
                                                    } else {
                                                        $total_course_duration += $item['duration'];
                                                        $dates[$counter]['duration'] = $item['duration'];
                                                    }
                                                }
                                            }
                                            $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                                            $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                                            $dates[$counter]['time'] = $item['time'];
                                            $counter++;
                                        }
                                    }
                                    $currentDate->addDay();
                                    if ($course_type == "2") {
                                        $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                                    }
                                }
                                $total_member_course_hours = ($total_course_duration + $usedHours) / 60;


                                $teacher_tz = teacher_tz($course_member->teacher_id); # get tz from DB
                                $parent_tz = $parent->timezone; # get parent tz from DB
                                $system_tz = system_tz(); # get system tz from DB

                                foreach ($dates as $schedual_item) {
                                    $date = date("Y-m-d", strtotime($schedual_item['date']));
                                    $time = date("H:i", strtotime($schedual_item['time']));

                                    $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); // date time to run in the function to get teacher time when equal student time
                                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); // get teacher time from student time (helper function in public_helper.php)
                                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); // get teacher time from student time (helper function in public_helper.php)

                                    $duration = $schedual_item['duration'];
                                    $teacher_id = $course_member->teacher_id;

                                    $classesinputs = [
                                        'parent_id' => $course_member->parent_id,
                                        'student_id' => $course_member->family_member_id,
                                        'teacher_id' => $teacher_id,
                                        'user_id' => Auth::user()->id,
                                        'admin_date' => date('Y-m-d', strtotime($system_time)),
                                        'student_date' => date('Y-m-d', strtotime($student_time)),
                                        'teacher_date' => date('Y-m-d', strtotime($teacher_time)),
                                        'admin_time' => date('H:i', strtotime($system_time)),
                                        'student_time' => date('H:i', strtotime($student_time)),
                                        'teacher_time' => date('H:i', strtotime($teacher_time)),
                                        'day' => day_code($schedual_item['name']),
                                        'duration' => $duration,
                                        'status' => 1, // status of class and trial from 1 to 11
                                        'type' => 1, // 1 => Class || 2 => Trial
                                        'class_status' => $course_member->status, // Status of payment (course status)
                                        'price' => $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null,
                                        'accounting_statement' => 1, // 1 => paid || 2 => paid if continue || 3 => free (According to teacher)
                                        'active_course_id' => $course_member->course_id,
                                        'member_course_id' => $course_member->id,
                                    ];

                                    // Check if the record already exists
                                    $existingRecord = MemberCourseDetails::where('parent_id', $course_member->parent_id)
                                        ->where('student_id', $course_member->family_member_id)
                                        ->where('teacher_id', $teacher_id)
                                        ->where('admin_date', $classesinputs['admin_date'])
                                        ->where('member_course_id', $course_member->id)
                                        ->where('admin_time', $classesinputs['admin_time'])
                                        ->first();

                                    // If the record doesn't exist, create a new one
                                    if (!$existingRecord) {
                                        MemberCourseDetails::create($classesinputs);
                                    }
                                }
                            }
                        }
                    } else if ($last_session) {
                        $this->renew_course($request->class_id);
                    }
                }
            }

            //            DB::commit();
            return response()->json([
                'msg' => "Added successfully",
                'status' => 1
            ], 200);
        } catch (Exception $e) {
            //            DB::rollBack();
            return response()->json([
                'msg' => $e->getMessage(),
                'line' => $e->getLine(),
                //                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    /////////////////////////// NEW FUNCTION ?//./////

    public function member_course_child($id)
    {
        $hours = MemberCourseDetails::where('student_id', $id)->get();
        $houre_collection = 0;
        foreach ($hours as $hour) {
            if ($hour->status == 8 || $hour->status == 4) {
                $houre_collection += $hour->duration / 60;
            }
        }
        return $houre_collection;
    }

    public function member_course_hours($id)
    {

        $hours = MemberCourseDetails::where('student_id', $id)->get();
        $houre_collection = 0;
        foreach ($hours as $hour) {
            $houre_collection += $hour->duration / 60;
        }
        return $houre_collection;
    }

    public function mark_as_absent(Request $request)
    {
        $request->validate([
            'class_id' => 'required|numeric',
            'absent_by' => 'required|numeric',
            'note' => 'nullable|string'
        ]);
        try {
            DB::beginTransaction();
            $member_course_id = MemberCourseDetails::select('group_id', 'type', 'member_course_id', 'student_id', 'active_course_id', 'student_date', 'parent_id', 'id')->find($request->class_id);
            $sesions = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->find($request->class_id);
            if ($request->absent_by == "4" ) {
            $member_course_id->update([
                'status' => $request->absent_by,
                'note' => $request->note,
            ]);
            }
            else {
                $member_course_id->update([
                    'status' => $request->absent_by,
                    'note' => $request->note,
                ]);
                    // reschdual
                    $request->validate([
                        "date" => "required|required|date",
                        "time" => "required|date_format:H:i",
                    ]);
                  $classDetails = MemberCourseDetails::find($request->class_id);
                    if ($classDetails->type == '3') {
                        $teacherDate = Teacher::select('timezone', 'group_id')->find($classDetails->teacher_id);
                        $date = date(
                            "Y-m-d",
                            strtotime($request->date)
                        );
                        $time = date("H:i", strtotime($request->time));
                        $teacher_tz = $teacherDate->timezone; # get tz from DB
                        $system_tz = system_tz(); # get system tz from DB

                        $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                        $system_time = convertTimezone($teacher_time, $teacher_tz, $system_tz);

                        $newClass = $classDetails->replicate();
                        $newClass->admin_date = date('Y-m-d', strtotime($system_time));

                        $newClass->teacher_date = date('Y-m-d', strtotime($teacher_time));
                        $newClass->admin_time = date('H:i', strtotime($system_time));
                        $newClass->teacher_time = date('H:i', strtotime($teacher_time));
                        $newClass->reschedual_from = $request->class_id;

                        $newClass->status = '1';
                        $newClass->re_status = "9";
                        $newClass->save();
                        foreach ($classDetails->groupSessions as $group_session) {
                            $group_session->update([
                                'status' => $request->absent_by,
                            ]);

                            $parentData = Student::select('timezone', 'group_id')->find($group_session->parent_id);
                            $date = date(
                                "Y-m-d",
                                strtotime($request->date)
                            );
                            $time = date("H:i", strtotime($request->time));
                            $parent_tz = $parentData->timezone; # get parent tz from DB

                            $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                            $student_time = convertTimezone($teacher_time, $teacher_tz, $parent_tz);

                            $newGroupSession = $group_session->replicate();
                            $newGroupSession->student_date = $student_time;
                            $newGroupSession->student_time = $student_time;
                            $newGroupSession->class_id = $newClass->id;
                            $newGroupSession->status = '1';

                            $newGroupSession->save();
                        }
                    } else {

                        $parentData = Student::select('timezone', 'group_id')->find($classDetails->parent_id);
                        $teacherDate = Teacher::select('timezone', 'group_id')->find($classDetails->teacher_id);

                        $date = date("Y-m-d", strtotime($request->date));
                        $time = date("H:i", strtotime($request->time));
                        $teacher_tz = $teacherDate->timezone; # get tz from DB
                        $parent_tz = $parentData->timezone; # get parent tz from DB
                        $dateyear = Carbon::parse($request->date);
                        $shortDayName = date('D', strtotime($dateyear));
                        if ($request->cancelTzType == '1') {
                            // Admin enter reschedual data and time in Student Timezone
                            $student_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz);
                        } else {
                            // Admin enter reschedual data and time in Teacher Timezone
                            $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                            $student_time = convertTimezone($teacher_time, $teacher_tz, $parent_tz);
                        }
                        $system_tz = system_tz(); # get system tz from DB
                        $system_time = convertTimezone($student_time, $parent_tz, $system_tz);

                        $newClass = MemberCourseDetails::find($request->class_id)->replicate();

                        // MemberCourseDetails::find($request->session_id)->update([
                        $newClass->admin_date = date('Y-m-d', strtotime($system_time));
                        $newClass->student_date = $student_time;
                        $newClass->teacher_date = date('Y-m-d', strtotime($teacher_time));
                        $newClass->admin_time = date('H:i', strtotime($system_time));
                        $newClass->student_time = $student_time;
                        $newClass->teacher_time = date('H:i', strtotime($teacher_time));
                        $newClass->t_start_at = null;
                        $newClass->s_start_at = null;
                        $newClass->reschedual_from = $request->class_id;
                        $newClass->status = '1';
                        $newClass->day = day_name_fun($shortDayName);
                        $newClass->re_status = "9";

                        $newClass->save();
                            // send message two times for parent and teacher
                        }
            }
            if (!is_null($member_course_id)) {
                if ($member_course_id->group_id != null && $member_course_id->type == 3) {
                    $member_course_id->groupSessions()->update(['status' => $request->absent_by]);
                } else if ($member_course_id->type == "1") {
                    $parent_on = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)->orderBy('student_date', 'DESC')->first();

                    $last_session = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)
                        ->where('status', '1')
                        ->where('student_date', '>', $member_course_id->student_date)
                        ->orderBy('student_date', 'DESC')
                        ->get()
                        ->isEmpty();
                    $student = Student::find($parent_on->parent_id);
                    if ($student->course_type == 2) {
                        $distinct_course_ids = MemberCourse::select('id')
                            ->where('parent_id', $student->id)->whereIn('status', [1, 2])->pluck('id');
                        $course_member_ids = [];
                        foreach ($distinct_course_ids as $course_id) {

                            $first_id = MemberCourseDetails::where('member_course_id', $course_id)->first()->id;
                            $course_member_ids[] = $first_id;
                        }
                        $total = 0;
                        $remin = 0;
                        foreach ($distinct_course_ids as $distinct_course_id) {
                            $total += $this->collect_hours($distinct_course_id);
                        }
                        $remin = $student->total_hour - $total;
                        $distinct_courses = MemberCourseDetails::select('id', 'status')->where('parent_id', $student->id)->get();
                        foreach ($distinct_courses as $distinct_course) {
                            if ($distinct_course->status == 1) {
                                if ($distinct_course->duration > $remin * 60) {
                                    $distinct_course->update([
                                        'duration' => $remin * 60,
                                    ]);
                                }
                            }
                        }
                        if ($student->total_hour <= $total) {
                            $course_changes = [];
                            foreach ($course_member_ids as $studented) {
                                $this->renew_courseS($studented, $course_changes);
                            }
                            // Create one invoice only at the end of the loop
                            if (!empty($course_changes)) {
                                $parent = Student::select('invoice_payment_type', 'currency', 'fees', 'id')->find($member_course_id->parent_id);

                                if ($parent->invoice_payment_type == '1') {
                                    // It is automatic invoice
                                    $prfix = substr(system_details()->company_name, 0, 2);
                                    $serialNumber = $prfix . random_int(10000, 99999);
                                    while (Invoice::where('serial', $serialNumber)->exists()) {
                                        $serialNumber = $prfix . random_int(10000, 99999);
                                    }

                                    $new_invoice = new Invoice();
                                    $new_invoice->serial = $serialNumber;
                                    $new_invoice->price = array_sum(array_map(function ($id) {
                                        $course = MemberCourse::find($id);
                                        return $course->price;
                                    }, $course_changes)); // Sum the prices of all new courses
                                    $new_invoice->additional = 0;
                                    $new_invoice->discount = 0;
                                    $new_invoice->currency = $parent->currency;
                                    $new_invoice->fees = $parent->fees / 100;
                                    $new_invoice->status = 0;
                                    $new_invoice->due_date = date('Y-m-d', time());
                                    $new_invoice->parent_id = $parent->id;
                                    $new_invoice->member_course_id = $course_changes; // Assign the array of course IDs
                                    $new_invoice->save();

                                    // Update each new course with the invoice ID
                                    foreach ($course_changes as $course_id) {
                                        $new_course = MemberCourse::find($course_id);
                                        $new_course->has_invoice = $new_invoice->id;
                                        $new_course->save();
                                    }
                                }
                            }
                            foreach ($distinct_courses as $distinct_course) {
                                if ($distinct_course->status != 8 && $distinct_course->status != 4 && $distinct_course->status != 3 && $distinct_course->status != 5) {
                                    $distinct_course->forceDelete();
                                }
                            }

                        } else {
                            if ($parent_on->id == $request->class_id) {
                                $course_member = MemberCourse::with('invoice')->find($parent_on->member_course_id);
                                $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $parent_on->member_course_id)->sum('duration');
                                $max_course_duration = ($student->total_hour * 60) - $usedHours;
                                $parent = Student::find($parent_on->parent_id,);
                                $parent_hour_rate = $parent->hour_rate; # total parent hours
                                $course_type = $parent->course_type;
                                $total_hour_parent_duration = $parent->total_hour * 60;
                                $unseen_total_course_duration = 0;
                                $sechedual_json = json_decode($course_member->schedule, 'true');
                                $startDate = Carbon::createFromFormat('Y-m-d', $course_member['start_date']); # start date of course getting from user
                                $total_course_duration = 0;
                                $currentDate = $startDate->copy();
                                $dates = [];
                                $counter = 0;
                                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                                if ($course_type == "2") {
                                    // subscription
                                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                                }
                                while ($condition) {
                                    foreach ($sechedual_json as $item) {
                                        // Check if the value is present and matches the current day's English day name
                                        if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                                            if (!$item['time']) {
                                                session()->flash('danger', 'someting went wrong times field on schedual is missing');
                                                return back()->withInput();
                                            }

                                            if (!$item['duration']) {
                                                session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                                                return back()->withInput();
                                            }
                                            if ($course_type == "2") {
                                                if ($total_course_duration >= $max_course_duration) {
                                                    if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                                        $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                                        $dates[$counter]['duration'] = $remaining;
                                                        $unseen_total_course_duration += $remaining;
                                                    } else {
                                                        $unseen_total_course_duration += $item['duration'];
                                                        $dates[$counter]['duration'] = $item['duration'];
                                                    }
                                                } else {
                                                    if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                                        $remaining = $max_course_duration - $total_course_duration;
                                                        $dates[$counter]['duration'] = $remaining;
                                                        $total_course_duration += $remaining;
                                                    } else {
                                                        $total_course_duration += $item['duration'];
                                                        $dates[$counter]['duration'] = $item['duration'];
                                                    }
                                                }
                                            }
                                            $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                                            $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                                            $dates[$counter]['time'] = $item['time'];
                                            $counter++;
                                        }
                                    }
                                    $currentDate->addDay();
                                    if ($course_type == "2") {
                                        $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                                    }
                                }
                                $total_member_course_hours = ($total_course_duration + $usedHours) / 60;


                                $teacher_tz = teacher_tz($course_member->teacher_id); # get tz from DB
                                $parent_tz = $parent->timezone; # get parent tz from DB
                                $system_tz = system_tz(); # get system tz from DB

                                foreach ($dates as $schedual_item) {
                                    $date = date("Y-m-d", strtotime($schedual_item['date']));
                                    $time = date("H:i", strtotime($schedual_item['time']));

                                    $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); // date time to run in the function to get teacher time when equal student time
                                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); // get teacher time from student time (helper function in public_helper.php)
                                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); // get teacher time from student time (helper function in public_helper.php)

                                    $duration = $schedual_item['duration'];
                                    $teacher_id = $course_member->teacher_id;

                                    $classesinputs = [
                                        'parent_id' => $course_member->parent_id,
                                        'student_id' => $course_member->family_member_id,
                                        'teacher_id' => $teacher_id,
                                        'user_id' => Auth::user()->id,
                                        'admin_date' => date('Y-m-d', strtotime($system_time)),
                                        'student_date' => date('Y-m-d', strtotime($student_time)),
                                        'teacher_date' => date('Y-m-d', strtotime($teacher_time)),
                                        'admin_time' => date('H:i', strtotime($system_time)),
                                        'student_time' => date('H:i', strtotime($student_time)),
                                        'teacher_time' => date('H:i', strtotime($teacher_time)),
                                        'day' => day_code($schedual_item['name']),
                                        'duration' => $duration,
                                        'status' => 1, // status of class and trial from 1 to 11
                                        'type' => 1, // 1 => Class || 2 => Trial
                                        'class_status' => $course_member->status, // Status of payment (course status)
                                        'price' => $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null,
                                        'accounting_statement' => 1, // 1 => paid || 2 => paid if continue || 3 => free (According to teacher)
                                        'active_course_id' => $course_member->course_id,
                                        'member_course_id' => $course_member->id,
                                    ];

                                    // Check if the record already exists
                                    $existingRecord = MemberCourseDetails::where('parent_id', $course_member->parent_id)
                                        ->where('student_id', $course_member->family_member_id)
                                        ->where('teacher_id', $teacher_id)
                                        ->where('admin_date', $classesinputs['admin_date'])
                                        ->where('member_course_id', $course_member->id)
                                        ->where('admin_time', $classesinputs['admin_time'])
                                        ->first();

                                    // If the record doesn't exist, create a new one
                                    if (!$existingRecord) {
                                        MemberCourseDetails::create($classesinputs);
                                    }
                                }
                            }
                        }
                    } elseif ($last_session) {

                        $this->renew_course($request->class_id);
                    }
                }
            }

            if ($request->sendMessage == '1') {
                $request->validate([
                    'message' => 'required|string',
                ]);
                if ($request->absent_by == "4") {
                    $this->sendClassUpdateByAllMethods($request->class_id, "4", null, null, $request->message);
                } else {
                    $this->sendClassUpdateByAllMethods($request->class_id, "6", null, null, $request->message, 1);
                }
            } elseif ($request->sendMessage == '0') {
                if ($request->absent_by == "4") {
                    $this->sendClassUpdateByAllMethods($request->class_id, "4");

                } else {
                    $this->sendClassUpdateByAllMethods($request->class_id, "6", reciever: 1);
                }
            }

            DB::commit();
            return response()->json([
                'msg' => "Marked As Absent Successfully",
                'status' => 1
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                //                'msg' => "Something is wrong try again later",
                'msg' => $e->getMessage(),
                'line'=>$e->getLine(),
                'status' => 0
            ], 200);
        }
    }

    public function send_login_data(Request $request)
    {
        $request->validate([
            'type' => "required|string",
            'id' => 'required|numeric',
        ]);

        if ($request->type == 'teacher') {
            $parentData = Teacher::select('user_name', 'phone', 'group_id')->where('id', $request->id)->first();
            $sendToGroup = $parentData->group_id;
            $username = $parentData->user_name;
            $password = passwordsUpdate::select('password')->where([['user_type', '2'], ['user_id', $request->id]])->first()->password;
            $linkDirect = route('teacher.login.form');
            $message = "*Your Login Details*\n\n*Direct link:* " . $linkDirect . "\n\n*Username:* $username\n*Password:* $password\n-------------------------" . "\n" . "*Our Privacy:* " . route('teacher.privacy') . "\n\n*" . system_details()->company_name . "* Support team";
        }
        if ($request->type == 'parent') {
            $parentData = Student::select('phone', 'user_name', 'group_id')->where('id', $request->id)->first();
            $sendToGroup = $parentData->group_id;
            $username = $parentData->user_name;
            $password = passwordsUpdate::select('password')->where([['user_type', '1'], ['user_id', $request->id]])->first()->password;
            $linkDirect = route('student.login.form');
            $message = "*Your Login Details*\n\n*Direct link:* " . $linkDirect . "\n\n*Username:* $username\n*Password:* $password\n------------------------" . "\n" . "*Our Privacy:* " . route('student.privacy') . "\n\n*" . system_details()->company_name . "* Support team";
        }


        // $message = "*Loginde"
        // $data = Whatsapp_sender::create([
        //     'is_private' => '1',
        //     'group_id' => $sendToGroup,
        //     'number' => $sendTonumber,
        //     'alt_group' => system_details()->group_id,
        //     'message' => $message
        // ]);

        $data = $this->whatsappSender([$sendToGroup, "$parentData->phone"], "$message", "high");


        // return redirect()->back();
        if ($data) {
            return response()->json([
                'msg' => "Sent successfully",
                'status' => 1
            ], 200);
        }
    }

    public function send_session_reminder(Request $request)
    {
        $request->validate([
            'session_id' => 'required|numeric',
        ]);

        $session = MemberCourseDetails::find($request->session_id);

        if (is_null($session)) {
            return response()->json([
                "msg" => "Session Not Found",
                "status" => 0
            ]);
        }

        $parent_name = $session->parent->first_name . " " . $session->parent->last_name;
        $teacher_name = $session->teacher->first_name . " " . $session->teacher->last_name;

        $request_notes = "";

        if (!is_null($session->t_start_at) and $session->status == 2) {
            $sendToGroup = $session->parent->group_id;
            $message = "Assalamu Alaikum, $parent_name\nTeacher $teacher_name is still waiting for student " . $session->student->name . "\n\n" . system_details()->company_name . " Support team";
            $student_result = $this->whatsappSender([$sendToGroup, $session->parent->phone], $message, "high");
            if (!$student_result) {
                $request_notes = "Couldn't send reminder to student";
            }
        }

        if (is_null($session->t_start_at) and $session->status == 2) {
            $sendToGroup = $session->teacher->group_id;
            $message = "Student " . $session->student->name . " is still waiting for you \n\n" . system_details()->company_name . " Support team";
            $teacher_result = $this->whatsappSender([$sendToGroup, $session->parent->phone], $message, "high");
            if (!$teacher_result) {
                $request_notes .= $request_notes != "" ? "<br>" : null . "Couldn't send reminder to Teacher";
            }
        }

        if ((!isset($student_result) and !is_null($session->t_start_at)) or (!isset($teacher_result) and is_null($session->t_start_at))) {
            return response()->json([
                'msg' => $request_notes,
                'status' => 2
            ], 200);
        } else if ((!isset($student_result) and !is_null($session->t_start_at)) and (!isset($teacher_result) and is_null($session->t_start_at))) {
            return response()->json([
                'msg' => "Failed to send reminders",
                'status' => 2
            ], 200);
        } else {
            return response()->json([
                'msg' => "Message Sent Successfully",
                'status' => 1
            ], 200);
        }
    }

    public function checkAvailabilityClass(Request $request)
    {
        //        return $request;
        if (!is_null($request->makupclass)) {
            if ($request->makupclass == 2 or $request->makupclass == 0) {
                return response()->json([
                    "status" => 1
                ]);
            }
        }

        if (is_null($request->date) or is_null($request->time)) {
            return response()->json([
                "msg" => "Please provide a date and time",
                "status" => -1
            ]);
        }

        $session = MemberCourseDetails::find($request->session_id);

        if (is_null($session)) {
            return response()->json([
                "msg" => "Session Not Found",
                "status" => -1
            ]);
        }

        if (!is_null($request->makupclass)) { // cancel
            $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time", $session->teacher->timezone);

            if ($request->cancelTzType == 1) { // student tz
                $teacher_datetime->addHours($this->getTimezoneDiff($session->parent->timezone, $session->teacher->timezone));
            }
            $duration = $session->duration;
        } else { // edit
            $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time");
            $duration = $request->duration;
        }

        if (is_null($request->makupclass) && $request->teacher_id != $session->teacher_id) { // edit and changed teacher
            $teacher_datetime->addHours($this->getTimezoneDiff($session->teacher->timezone, teacher_tz($request->teacher_id)));
        }

        $availability = checkAvailability($teacher_datetime->format('H:i'), $teacher_datetime->addMinutes($duration)->format('H:i'), [day_code(substr($teacher_datetime->format('l'), 0, 3))], $request->teacher_id ?? $session->teacher_id);

        if (!$availability) {
            return response()->json([
                "msg" => "This period is marked as <b>NOT</b> Available!",
                "status" => -1,
            ]);
        }

        if (!is_null($request->makupclass) and $session->type == 3) {
            $default_courses = [];
        } else {
            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where([['teacher_id', $request->teacher_id], ['member_course_id', '!=', $session->member_course_id]])
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
        }

        $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
            ->where('teacher_id', $request->teacher_id)
            ->where('id', '!=', $session->id)
            ->whereIn('class_status', ['0', '1', '2', '3'])
            ->get();

        if (!is_null($request->makupclass)) { // cancel
            $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time", $session->teacher->timezone);

            if ($request->cancelTzType == 1) { // student tz
                $teacher_datetime->addHours($this->getTimezoneDiff($session->parent->timezone, $session->teacher->timezone));
            }
            $duration = $session->duration;
        } else { // edit
            $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time");
            $duration = $request->duration;
        }

        if (is_null($request->makupclass) && $request->teacher_id != $session->teacher_id) { // edit and changed teacher
            $teacher_datetime->addHours($this->getTimezoneDiff($session->teacher->timezone, teacher_tz($request->teacher_id)));
        }

        $final_result = ["status" => 1, "sessions" => ["conflict_number" => 0, "conflicted_sessions" => []], "courses" => ["conflict_number" => 0, "conflicted_courses" => []]];

        $result = checkAvailablitiyTeacher($teacher_datetime->format("Y-m-d H:i"), $duration, $default_courses, $check_sessions);

        if (!$result[0]) {
            $final_result["sessions"]["conflict_number"] += $result[1]["conflicted_sessions_number"];
            foreach ($result[1]["sessions"] as $session_conflict) {
                $final_result["sessions"]["conflicted_sessions"][] = $session_conflict;
            }

            $final_result["courses"]["conflict_number"] += $result[2]["conflicted_courses_number"];
            foreach ($result[2]["courses"] as $course_conflict) {
                $final_result["courses"]["conflicted_courses"][] = $course_conflict;
            }

            $final_result["status"] = 0;
        }

        $msg = "Teacher " . teacher_name($request->teacher_id) . " with student " . student_name($session->student_id) . " has " . ($final_result["sessions"]["conflict_number"] != 0 ? "<b>" . $final_result["sessions"]["conflict_number"] . " session" . ($final_result["sessions"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . ($final_result["courses"]["conflict_number"] != 0 ? ($final_result["sessions"]["conflict_number"] != 0 ? " and " : null) . "<b>" . $final_result["courses"]["conflict_number"] . " default course" . ($final_result["courses"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . " conflicting with this date and time";

        if ($final_result["sessions"]["conflict_number"] == 1 and $final_result["courses"]["conflict_number"] == 0) {
            $msg = $final_result["sessions"]["conflicted_sessions"][0];
        }

        if ($final_result["sessions"]["conflict_number"] == 0 and $final_result["courses"]["conflict_number"] == 1) {
            $msg = $final_result["courses"]["conflicted_courses"][0];
        }

        return response()->json([
            "msg" => $msg,
            "status" => $final_result["status"]
        ]);
    }

    public function edit_one_class(Request $request)
    {

        try {
            DB::beginTransaction();
            $request->validate([
                "session_id" => "required|numeric",
                "date" => "required|date_format:Y-m-d",
                "time" => "required|date_format:H:i",
                "duration" => "required|numeric",
                "teacher_id" => "required|numeric",
            ]);

            $session = MemberCourseDetails::findOrFail($request->session_id);
            $time_student = Carbon::createFromFormat('H:i:s', $session->student_time);
            $time_teacher = Carbon::createFromFormat('H:i:s', $session->teacher_time);
            $old_student_time = $time_student->format('H:i');
            $old_teacher_time = $time_teacher->format('H:i');
            $teacher_tz = teacher_tz($request->teacher_id);
            $duration_diff = $request->duration - $session->duration;
            $request->date = $session->student_date;
            $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time");

            if ($request->teacher_id != $session->teacher_id) {
                $teacher_datetime->addHours($this->getTimezoneDiff($session->teacher->timezone, $teacher_tz));
            }

            $admin_datetime = $teacher_datetime->copy()->addHours($this->getTimezoneDiff($teacher_tz, system_tz()));
            $student_datetime = $teacher_datetime->copy()->addHours($this->getTimezoneDiff($teacher_tz, $session->parent->timezone));

            $data = [
                "teacher_date" => $teacher_datetime->format("Y-m-d"),
                "admin_date" => $admin_datetime->format("Y-m-d"),
                "student_date" => $student_datetime->format("Y-m-d"),
                "teacher_time" => $teacher_datetime->format("H:i"),
                "student_time" => $student_datetime->format("H:i"),
                "admin_time" => $admin_datetime->format("H:i"),
                "teacher_id" => $request->teacher_id,
                "duration" => $request->duration
            ];

            $session->update($data);

            $member_course = $session->member_course;

            $total_member_course_hours = $member_course->total_hours + ($duration_diff / 60);
            $parent_hour_rate = $session->parent->hour_rate;
            $parent_total_hours = $session->parent->total_hour;
            $course_type = $session->parent->course_type;

            $total_member_course_price = 0;

            if ($course_type == "0") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent_total_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent_total_hours; # price of course
                }
            } else if ($course_type == "1" or $course_type == "2") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $total_member_course_hours; # price of course
                }
            }

            $member_course->update([
                "total_hours" => $total_member_course_hours,
                "price" => $total_member_course_price
            ]);

            if (!is_null($member_course->invoice) and $member_course->invoice->status == 0 and $course_type == 1) { // check if it has invoice and if it is unpaid and course type
                $member_course->invoice->update([
                    "price" => $total_member_course_price
                ]);
            }

            $this->sendClassUpdateByAllMethods($session->id, 10, $student_datetime->format("Y-m-d"), $student_datetime->format("H:i"), new_teacher_id: $request->teacher_id != $session->teacher_id ? $request->teacher_id : null, new_duration: $request->duration, old_time: $old_student_time);
            $this->sendClassUpdateByAllMethods($session->id, 10, $teacher_datetime->format("Y-m-d"), $teacher_datetime->format("H:i"), reciever: 1, new_teacher_id: $request->teacher_id != $session->teacher_id ? $request->teacher_id : null, new_duration: $request->duration, old_time: $old_teacher_time);

            DB::commit();
            session()->flash('success', "Session Updated Successfully");
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', $e->getMessage());
        }
        return back();
    }

    public function cancel_classes_reschdual(Request $request)
    {
//return $request;
        $request->validate([
            "cancel_by" => "required|numeric",
            "session_id" => "required|numeric",
            "makupclass" => "required|numeric",
            "note" => "nullable|string",
            "cancelTzType" => "required|numeric|in:1,2"
        ]);

        try {
            DB::beginTransaction();
            $session = MemberCourseDetails::find($request->session_id);
            $session->update([
                'status' => $request->cancel_by,
                'note' => $request->note,
            ]);
            if (is_null($session->group_id)) {
                $course = $session->member_course;
                $course->update(['count_cancel' => $course->count_cancel + 1]);
            }
            if ($request->makupclass == '2') {
                $member_course_id = MemberCourseDetails::select('group_id', 'type', 'member_course_id', 'student_id', 'active_course_id', 'parent_id', 'student_date', 'id')->find($request->session_id);
                $last_session = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)
                    ->where('status', '1')
                    ->where('student_date', '>', $member_course_id->student_date)
                    ->orderBy('student_date', 'DESC')
                    ->get()
                    ->isEmpty();

                if ($last_session) {
                    $this->renew_course($request->session_id);
                }

            } elseif ($request->makupclass == '0') {
                // auto make-up

                $sourse__id_session = MemberCourseDetails::select('active_course_id', 'duration', 'id', 'day', 'teacher_time', 'student_time', 'class_status', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->find($request->session_id);

                $memebr_course__id = $sourse__id_session->member_course_id; # get course id to select all courses
                $sourse__id_duration_cancle = $sourse__id_session->duration; ////  1
                $sourse__id_session_day = MemberCourse::where('id', $sourse__id_session->member_course_id)->first();

                $collection = json_decode($sourse__id_session_day->schedule);
                // $nextValue = null;
                // $found = false;
                // $nextTime = '';

                $nextDurationSat = '';
                $nextDurationSun = '';
                $nextDurationMon = '';
                $nextDurationTue = '';
                $nextDurationWed = '';
                $nextDurationThu = '';
                $nextDurationFri = '';

                foreach ($collection as $item) {
                    if ($item->value == "Sat") {
                        $nextDurationSat = $item->duration;
                    }
                    if ($item->value == "Sun") {
                        $nextDurationSun = $item->duration;
                    }
                    if ($item->value == "Mon") {
                        $nextDurationMon = $item->duration;
                    }
                    if ($item->value == "Tue") {
                        $nextDurationTue = $item->duration;
                    }
                    if ($item->value == "Wed") {
                        $nextDurationWed = $item->duration;
                    }
                    if ($item->value == "Thu") {
                        $nextDurationThu = $item->duration;
                    }
                    if ($item->value == "Fri") {
                        $nextDurationFri = $item->duration;
                    }
                }


                $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'duration', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->orderBy('student_date', 'ASC')->get();
                $last_session = $total_course__sessions->last(); /// 2
                $last_duration = $last_session->duration; //// 2
                $swap = $last_duration;
                $last_duration = $sourse__id_duration_cancle;
                $swap_define = $sourse__id_session->duration;
                if ($sourse__id_session->parent->course_type == 2) {
                    if ($last_session->day == 0) {

                        $last_session->update([
                            'duration' => $nextDurationSat,
                        ]);
                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationSat;

                    } elseif ($last_session->day == 1) {

                        $last_session->update([
                            'duration' => $nextDurationSun,
                        ]);
                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationSun;

                    } elseif ($last_session->day == 2) {

                        $last_session->update([
                            'duration' => $nextDurationMon,
                        ]);

                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationMon;

                    } elseif ($last_session->day == 3) {

                        $last_session->update([
                            'duration' => $nextDurationTue,
                        ]);
                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationTue;

                    } elseif ($last_session->day == 4) {

                        $last_session->update([
                            'duration' => $nextDurationWed,
                        ]);
                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationWed;

                    } elseif ($last_session->day == 5) {

                        $last_session->update([
                            'duration' => $nextDurationThu,
                        ]);
                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationThu;
                    } else {
                        $last_session->update([
                            'duration' => $nextDurationFri,
                        ]);
                        $swap_define = ($sourse__id_duration_cancle + $swap) - $nextDurationFri;


                    }
                }

                $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->parent_id)->first();

                $teacherDate = Teacher::select('id', 'timezone', 'group_id')->where('id', $sourse__id_session->teacher_id)->first();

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
                    $classesinputs['duration'] = $swap_define;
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
                    $classesinputs['duration'] = $swap_define;
                    $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                    $classesinputs['reschedual_from'] = $sourse__id_session->id; # Status of payment (course status)
                    $classesinputs['re_status'] = 11; # Status of payment (course status)
                    $classesinputs['class_status'] = $sourse__id_session->class_status;
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $sourse__id_session->active_course_id;
                    $classesinputs['member_course_id'] = $memebr_course__id;
                    MemberCourseDetails::create($classesinputs);
                }

                if ($request->has('sendMessage') and $request->sendMessage == '1') {
                    $request->validate([
                        "sendMessage" => "required|numeric",
                    ]);
                    $this->sendClassUpdateByAllMethods($request->session_id, "7", null, null, null, 0);  // student
                    $this->sendClassUpdateByAllMethods($request->session_id, "7", null, null, null, 1);  // teacher
                }
            } elseif ($request->makupclass == '1') {
                // reschdual
                $request->validate([
                    "date" => "required|required|date",
                    "time" => "required|date_format:H:i",
                ]);
                $classDetails = MemberCourseDetails::find($request->session_id);

                if ($classDetails->type == 3) {
                    $teacherDate = Teacher::select('timezone', 'group_id')->find($classDetails->teacher_id);
                    $date = date(
                        "Y-m-d",
                        strtotime($request->date)
                    );
                    $time = date("H:i", strtotime($request->time));
                    $teacher_tz = $teacherDate->timezone; # get tz from DB
                    $system_tz = system_tz(); # get system tz from DB

                    $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                    $system_time = convertTimezone($teacher_time, $teacher_tz, $system_tz);

                    $newClass = $classDetails->replicate();
                    $newClass->admin_date = date('Y-m-d', strtotime($system_time));
                    $newClass->teacher_date = date('Y-m-d', strtotime($teacher_time));
                    $newClass->admin_time = date('H:i', strtotime($system_time));
                    $newClass->teacher_time = date('H:i', strtotime($teacher_time));
                    $newClass->reschedual_from = $request->session_id;

                    $newClass->status = '1';
                    $newClass->re_status = "9";
                    $newClass->save();
                    foreach ($classDetails->groupSessions as $group_session) {
                        $group_session->update([
                            'status' => $request->cancel_by,
                        ]);

                        $parentData = Student::select('timezone', 'group_id')->find($group_session->parent_id);
                        $date = date(
                            "Y-m-d",
                            strtotime($request->date)
                        );
                        $time = date("H:i", strtotime($request->time));
                        $parent_tz = $parentData->timezone; # get parent tz from DB

                        $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                        $student_time = convertTimezone($teacher_time, $teacher_tz, $parent_tz);

                        $newGroupSession = $group_session->replicate();
                        $newGroupSession->student_date = $student_time;
                        $newGroupSession->student_time = $student_time;
                        $newGroupSession->session_id = $newClass->id;
                        $newGroupSession->status = '1';

                        $newGroupSession->save();
                    }
                } else {
                    $parentData = Student::select('timezone', 'group_id')->find($classDetails->parent_id);
                    $teacherDate = Teacher::select('timezone', 'group_id')->find($classDetails->teacher_id);

                    $date = date("Y-m-d", strtotime($request->date));
                    $time = date("H:i", strtotime($request->time));
                    $teacher_tz = $teacherDate->timezone; # get tz from DB
                    $parent_tz = $parentData->timezone; # get parent tz from DB
                    $dateyear = Carbon::parse($request->date);
                    $shortDayName = date('D', strtotime($dateyear));

                    if ($request->cancelTzType == '1') {
                        // Admin enter reschedual data and time in Student Timezone
                        $student_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz);
                    } else {
                        // Admin enter reschedual data and time in Teacher Timezone
                        $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                        $student_time = convertTimezone($teacher_time, $teacher_tz, $parent_tz);
                    }
                    $system_tz = system_tz(); # get system tz from DB
                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz);

                    $newClass = MemberCourseDetails::find($request->session_id)->replicate();

                    // MemberCourseDetails::find($request->session_id)->update([
                    $newClass->admin_date = date('Y-m-d', strtotime($system_time));
                    $newClass->student_date = $student_time;
                    $newClass->teacher_date = date('Y-m-d', strtotime($teacher_time));
                    $newClass->admin_time = date('H:i', strtotime($system_time));
                    $newClass->student_time = $student_time;
                    $newClass->teacher_time = date('H:i', strtotime($teacher_time));
                    $newClass->t_start_at = null;
                    $newClass->s_start_at = null;
                    $newClass->reschedual_from = $request->session_id;
                    $newClass->status = '1';
                    $newClass->day = day_name_fun($shortDayName);
                    $newClass->re_status = "9";

                    $newClass->save();
                    // ]);

                    if ($request->has('sendMessage') and $request->sendMessage == '1') {
                        $request->validate([
                            "sendMessage" => "required|numeric",
                        ]);
                        // send message two times for parent and teacher
                        $this->sendClassUpdateByAllMethods($request->session_id, "3", $newClass->student_date, $newClass->student_time, null, 0);  // student
                        $this->sendClassUpdateByAllMethods($request->session_id, "3", $newClass->teacher_date, $newClass->teacher_time, null, 1);  // teacher
                    }
                }
            }
            DB::commit();
            return response()->json([
                'msg' => "Successfully",
                'status' => 1
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'msg' => $e,
                // 'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        $new_request = MemberCourseDetails::findOrfail($id);
        $new_request->update(['status' => $request->status]);
        session()->flash('success', 'Update Class Status Successfully');
        return redirect()->back();
    }

    public function edit($user_id, $student_id, $course_member_id, $member_course_details_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        $memberCourseDetails = MemberCourseDetails::findOrFail($member_course_details_id);
        // $languages = Language::select('id','code','name','name_native')->get();
        // $courses = Course::all();
        // $teachers = Teacher::where('status','Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        $resource['action'] = 'Edit';

        return view('management.views.' . $this->resource['view'] . '.edit', compact(
            'resource',
            'parent_id',
            'hours_average',
            'parent',
            'item',
            'available_hours_count',
            'memberCourse',
            'memberCourseDetails'
        ));
    }

    public function updateIfChanges($request, $id, $student_id, $member_course_id)
    {
        // return $request;
        $student = FamilyMembers::find($student_id);
        $parent = Student::find($id);
        $member_course = MemberCourse::find($member_course_id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']);
        $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d'));
        $dates = array_map(fn($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
        $arry_of_dates = [];
        $final_schedual = [];
        $total_member_course_duration = 0;
        $total_old_member_course_duration = 0;
        $total_member_course_price = 0;


        $today = Carbon::now()->format('Y-m-d');
        foreach ($member_course->member_course_details as $member_course_detail) {
            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
            $member_course_detail_date = Carbon::parse($member_course_detail_date);
            if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                // $total_member_course_duration +=$member_course_detail->duration;
                $total_old_member_course_duration += $member_course_detail->duration;
            } else {
                // $member_course_detail->forceDelete();
            }
        }

        // return $total_member_course_duration;
        foreach ($dates as $index => $date) {
            $first_section = explode(',', $date);
            $date = explode(' ', $first_section[0]);
            $arry_of_dates[$index]['date'] = $date[0];
            $arry_of_dates[$index]['name'] = $date[1];
        }
        $request_suggested_total_hours = $request->suggested_total_hours;

        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;
        // return $dates ;
        foreach ($arry_of_dates as $index1 => $arry_of_date) {
            foreach ($request->schedule as $index2 => $sched) {
                if (isset($sched['value'])) {
                    if (!$sched['time']) {
                        return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                    }
                    if (!$sched['duration']) {
                        return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                    }
                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                    if ($contains == true) {
                        if ($request->suggested_total_hours != null) {
                            // $request_suggested_total_hours=$request->suggested_total_hours;
                            // $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) -$total_member_course_duration;
                            $total_member_course_duration;
                            // if(($request->suggested_total_hours * 60) >$total_member_course_duration){
                            if ($total_suggested_total_hours_after_edits > $total_member_course_duration) {
                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                $total_member_course_duration += $sched['duration'];
                            } else {
                            }
                        } else {
                            $final_schedual[$index1]['date'] = $arry_of_date['date'];
                            $final_schedual[$index1]['name'] = $arry_of_date['name'];
                            $final_schedual[$index1]['time'] = $sched['time'];
                            $final_schedual[$index1]['duration'] = $sched['duration'];
                            $total_member_course_duration += $sched['duration'];
                        }
                    } elseif ($contains == false) {
                    }
                } else {
                }
            }
        }

        $total_member_course_duration;

        if (count($final_schedual) <= 0) {
            return back()->withErrors('somting went wrong you must select at least one day from Schedule ')->withInput();
        }
        // return $total_old_member_course_duration;
        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);
        // validation for total_member_course_hours
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        // return $total_used_hours_of_parent_member_courses;
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
            // validation false
            // return 'here';
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;
        $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
        foreach ($final_schedual as $schedual_item) {
            $schedual_item;
            $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
            $date = date("Y-m-d", strtotime($schedual_item['date']));
            $time = date("H:i", strtotime($schedual_item['time']));
            $date_time = date('Y-m-d H:i:s', strtotime("$date $time"));
            $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
            $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
            $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
            $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date, 'UTC');
            $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
            $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
            // check teacher doesn't have any active trial same time
            $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
                ->where('family_member_id', '!=', $student_id)
                ->where('status', 1)
                ->get();
            foreach ($teacherMemberCourses as $teacherMemberCourse) {
                foreach ($teacherMemberCourse->member_course_details as $tecMemberCourses) {
                    $teacherMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$tecMemberCourses->date $tecMemberCourses->time"));
                    $teacherMemberCoursesStart = $this->convertTimeToUTCzone($teacherMemberCoursesStart, 'UTC');
                    $teacherMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $teacherMemberCoursesStart, 'UTC');
                    $teacherMemberCoursesEnd = Carbon::parse($teacherMemberCoursesStart)->addMinutes($tecMemberCourses['duration']);
                    $teacherMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesStart, 'UTC');
                    $teacherMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesEnd, 'UTC');
                    if (
                        (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)))
                        ||
                        (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                    ) {
                        continue;
                    } else {
                        $check['$MemberCourseStart'] = $MemberCourseStart;
                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                        $check['$teacherMemberCourseDateTimeStart'] = $teacherMemberCourseDateTimeStart;
                        $check['$teacherMemberCourseDateTimeEnd'] = $teacherMemberCourseDateTimeEnd;
                        $check['1st'] = (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)));
                        $check['2nd'] = (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                        session()->flash('danger', 'Teacher has another session in this time');
                        return back()->withInput();
                    }
                }
            }

            $memberMemberCourses = MemberCourse::where('family_member_id', $student_id)
                ->where('course_id', '!=', $request['course_id'])
                ->where('status', 1)
                ->get();
            foreach ($memberMemberCourses as $memberMemberCourse) {
                foreach ($memberMemberCourse->member_course_details as $memMemberCourse) {
                    $studentMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$memMemberCourse->date $memMemberCourse->time"));
                    $studentMemberCoursesStart = $this->convertTimeToUTCzone($studentMemberCoursesStart, 'UTC');
                    $studentMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $studentMemberCoursesStart, 'UTC');
                    $studentMemberCoursesEnd = Carbon::parse($studentMemberCoursesStart)->addMinutes($memMemberCourse['duration']);
                    $StudentMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesStart, 'UTC');
                    $StudentMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesEnd, 'UTC');
                    if (
                        (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
                        ||
                        (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                    ) {
                        continue;
                    } else {
                        $check['$MemberCourseStart'] = $MemberCourseStart;
                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                        $check['$StudentMemberCourseDateTimeStart'] = $StudentMemberCourseDateTimeStart;
                        $check['$StudentMemberCourseDateTimeEnd'] = $StudentMemberCourseDateTimeEnd;
                        $check['1st'] = (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)));
                        $check['2nd'] = (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                        session()->flash('danger', 'family member has another session in this time');
                        return back()->withInput();
                    }
                }
            }
        }
        $inputs['total_hours'] = $total_member_course_hours;
        $inputs['price'] = $total_member_course_price;
        $inputs['start_date'] = $request['start_date'];
        $inputs['family_member_id'] = $student_id;
        $inputs['teacher_id'] = $request['teacher_id'];
        $inputs['course_id'] = $request['course_id'];
        $inputs['parent_id'] = $parent->id;
        $inputs['status'] = 1;

        $member_course->update($inputs);
        // $member_course = MemberCourse::create($inputs);

        $member_course->schedule = $request['schedule'];
        $member_course->save();


        $today = Carbon::now()->format('Y-m-d');
        foreach ($member_course->member_course_details as $member_course_detail) {
            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
            $member_course_detail_date = Carbon::parse($member_course_detail_date);
            if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                // return 'here 1';
            } else {
                $member_course_detail->forceDelete();
            }
        }

        foreach ($final_schedual as $item) {
            MemberCourseDetails::create(
                [
                    'member_course_id' => $member_course->id,
                    'day' => $item['name'],
                    'date' => $item['date'],
                    'time' => $item['time'],
                    'duration' => $item['duration'],
                    'status' => '1',
                    'type' => '1'
                ]
            );
        }


        $mesg = "update if change course";
        $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "courseupdates_student", customMessage: $mesg, reciever: 0);
        $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "course_updates", customMessage: $mesg, reciever: 1);


        session()->flash('success', __('dashboard.updated'));
        return redirect()->route('management.members.show', $id);
    }

    public function addClassCheckAvailability(Request $request)
    {
        //        return $request;
        if (is_null($request->date) or is_null($request->time)) {
            return response()->json([
                "msg" => "Please provide a date and time",
                "status" => -1
            ]);
        }

        $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
            ->where('teacher_id', $request->teacher_id)
            ->whereHas('member_course', function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            })
            ->get();
        $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
            ->where('teacher_id', $request->teacher_id)
            ->whereIn('class_status', ['0', '1', '2', '3'])
            ->get();

        $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time");

        $final_result = ["status" => 1, "sessions" => ["conflict_number" => 0, "conflicted_sessions" => []], "courses" => ["conflict_number" => 0, "conflicted_courses" => []]];

        $result = checkAvailablitiyTeacher($teacher_datetime->format("Y-m-d H:i"), $request->duration, $default_courses, $check_sessions);

        if (!$result[0]) {
            $final_result["sessions"]["conflict_number"] += $result[1]["conflicted_sessions_number"];
            foreach ($result[1]["sessions"] as $session_conflict) {
                $final_result["sessions"]["conflicted_sessions"][] = $session_conflict;
            }

            $final_result["courses"]["conflict_number"] += $result[2]["conflicted_courses_number"];
            foreach ($result[2]["courses"] as $course_conflict) {
                $final_result["courses"]["conflicted_courses"][] = $course_conflict;
            }

            $final_result["status"] = 0;
        }

        $msg = "You have " . ($final_result["sessions"]["conflict_number"] != 0 ? "<b>" . $final_result["sessions"]["conflict_number"] . " session" . ($final_result["sessions"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . ($final_result["courses"]["conflict_number"] != 0 ? ($final_result["sessions"]["conflict_number"] != 0 ? " and " : null) . "<b>" . $final_result["courses"]["conflict_number"] . " default course" . ($final_result["courses"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . " conflicting with this date and time";

        if ($final_result["sessions"]["conflict_number"] == 1 and $final_result["courses"]["conflict_number"] == 0) {
            $msg = $final_result["sessions"]["conflicted_sessions"][0];
        }

        if ($final_result["sessions"]["conflict_number"] == 0 and $final_result["courses"]["conflict_number"] == 1) {
            $msg = $final_result["courses"]["conflicted_courses"][0];
        }

        return response()->json([
            "msg" => $msg,
            "status" => $final_result["status"]
        ]);
    }

    public function add_classes(Request $request)
    {
        //        return $request;
        $request->validate([
            'member_course_id' => 'required|numeric',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|numeric',
            'teacher' => 'required|numeric',
            'accounting_statement' => 'required|numeric',
            // 'value.*' => 'required',
        ]);
        $date = date("Y-m-d", strtotime($request->date));
        $time = date("H:i", strtotime($request->time));
        $memberCourse = MemberCourse::find($request->member_course_id);
        if ($request->teacher == "0") {
            $teacherID = $memberCourse->teacher_id;
        } else {
            $teacherID = $request->teacher;
        }
        $parentID = $memberCourse->parent_id;
        $childID = $memberCourse->family_member_id;

        $teacher_tz = teacher_tz($teacherID); # get tz from DB
        $parent_tz = parent_tz($parentID); # get parent tz from DB
        $system_tz = system_tz(); # get system tz from DB

        $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

        $duration = $request['duration'];

        $datefor = Carbon::parse($date); // Replace with your date
        $shortDayName = $datefor->format('D');
        # this is mean no classes found in this date and time according to teacher
        $classesinputs['parent_id'] = $parentID;
        $classesinputs['student_id'] = $childID;
        $classesinputs['teacher_id'] = $teacherID;
        $classesinputs['user_id'] = Auth::user()->id;
        $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
        $classesinputs['student_date'] = $student_time;
        $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
        $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
        $classesinputs['student_time'] = $student_time;
        $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
        $classesinputs['day'] = day_code($shortDayName);
        $classesinputs['duration'] = $duration;
        $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
        $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
        $classesinputs['class_status'] = $memberCourse->status; # Status of payment (course status)
        $classesinputs['accounting_statement'] = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
        $classesinputs['active_course_id'] = $memberCourse->course_id;
        $classesinputs['member_course_id'] = $request->member_course_id;
        MemberCourseDetails::create($classesinputs);

        if ($request->accounting_statement == 1) {
            $course_hours = $memberCourse->total_hours;
            $course_price = $memberCourse->price;

            if (!is_null($course_price)) {
                $course_hour_rate = $memberCourse->price / $memberCourse->total_hours;
            } else if (!is_null($memberCourse->parent_hour_rate)) {
                $course_hour_rate = $memberCourse->parent_hour_rate;
            } else {
                $course_hour_rate = $memberCourse->parent->hour_rate;
            }

            $memberCourse->total_hours = $course_hours + $duration / 60;
            $memberCourse->price = $course_price + $course_hour_rate * $duration / 60;
            $memberCourse->save();

            if (!is_null($memberCourse->has_invoice) && $memberCourse->has_invoice != 0) {
                if ($memberCourse->invoice->status == 0) {
                    $invoice_price = $memberCourse->invoice->price;
                    $memberCourse->invoice->price = $invoice_price + $course_hour_rate * $duration / 60;
                    $memberCourse->invoice->save();
                }
            }
        }

        session()->flash('success', "Added successfully");
        return redirect()->back();
    }

    public function destroy($user_id, $student_id, $course_member_id, $member_course_details_id)
    {

        try {

            DB::beginTransaction();
            $member_course_detail = MemberCourseDetails::with('member_course')->find($member_course_details_id);
            Class_queue::where('class_id', $member_course_details_id)->forceDelete();
            $member_course = $member_course_detail->member_course;
            $member_course_rate = $member_course->price / $member_course->total_hours;
            $member_course->total_hours -= $member_course_detail->duration / 60;
            $member_course->price -= $member_course_rate * $member_course_detail->duration / 60;
            $member_course->save();
            $member_course_detail->delete();
            session()->flash('success', "Deleted successfully");
            return back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "$e");
            return back();
        }
    }

    public function member_class_details($id)
    {

        // return "gopod";
        $data = MemberCourseDetails::withTrashed()->with('groupSessions')->findOrFail($id);
        $timeline = Activity::where([['log_name', 'Classes'], ['subject_id', $id]])->orderBy('id', 'DESC')->paginate(150);
        $queues = Class_queue::where('class_id', $id)->orderBy('id', 'ASC')->get();
        // $attendStudent = GroupSessions::where(['attend', $id])->orderBy('id')->get();
        $counter = 1;
        return view('management.views.member_course_details.show_class_details', compact('data', 'timeline', 'queues', 'counter'));
    }

    public function member_course_details($id)
    {
        $data = MemberCourse::withTrashed()->findOrFail($id);

        $mergedDetails = $data->member_course_details()->orderBy('student_date', 'ASC')->get();

        if ($data->parent->course_type == 2) {
            $student = Student::where('id', $data->parent_id)->first(); ///good
            $parent = Student::find($student->id);
            $FAMI_student = FamilyMembers::where('parent_id', $parent->id)->get();
            $id_student = [];
            foreach ($FAMI_student as $FAMI_studen) {
                $id_student[] = $FAMI_studen->id;
            }
            $data_shows = MemberCourse::with(['member_course_details' => function ($query) {
                $query->orderBy('student_date', 'ASC');
            }])->whereIn('status', [0, 1, 2])->whereIn('family_member_id', $id_student)->get();

            $sum = 0;
            $array_all = [];
            foreach ($data_shows as $distinct_course) {
                foreach ($distinct_course->member_course_details as $jgh) {
                    $array_all[] = $jgh;
                }
            }
            $sumduration_attand_absent = 0;

            $array_ones = [];
            $dura = 0;
            $Duration = 0;
            $total_hpours_student = $data->total_hours * 60;
            foreach ($array_all as $arr_one) {

                if ($arr_one->status == 8 || $arr_one->status == 4) {
                    $sumduration_attand_absent += $arr_one->duration;
                }
                if ($arr_one->student_id == $data->family_member_id) {
                    $array_ones[] = $arr_one;
                }
            }
            ////////////////////////////////////// spicallo //////////////
            foreach ($array_ones as $to_all) {
                if ($Duration < $total_hpours_student) {
                    $Duration += $to_all->duration;
                }
            }
            ///////////////////////////////////////////////////////////// good //////////////////////////
            $val = 0;
            $parent_hours_total = $student->total_hour; //8 * 60
            $total_duration_parent = $parent_hours_total * 60;
            $data->load(['member_course_details' => function ($query) {
                $query->orderBy('student_date', 'ASC');
            }]);
            $counter = 0;
            $mergedDetails = [];
            /////////////////////////////////////////////////////////////l
            foreach ($data->member_course_details()->orderBy('student_date', 'ASC')->get() as $detail) {
                if ($detail->status != 1) {
                    $counter += $detail->duration;
                }
                if ($detail->status == 8 || $detail->status == 4) {
                    $dura += ($detail->duration / 60);
                }
                if ($val < $total_hpours_student || in_array($detail->status, [8, 2, 5, 6, 4, 7, 9, 10, 11, 3])) {
                    $val += $detail->duration;
                    $mergedDetails[] = $detail;
                } elseif ($sumduration_attand_absent < $total_duration_parent && $counter >= $total_hpours_student || in_array($detail->status, [8, 5, 4, 3])) {

                    if ($detail->status == 1) {
                        $mergedDetails[] = $detail;
                        $data->update(['update_hours' => $dura]);
                        break;
                    }
                } else {
                    $data->member_course_details->pop();
                }
            }
            $duration_student = $dura;
            $new_price = $duration_student * $student->hour_rate;
            if ($data->status == 5) {
                $data->update([
                    'update_hours' => $duration_student,
                    'price' => $new_price,
                ]);
            }
        }
        $count_cancle = 0;
        foreach ($mergedDetails as $mergedDetail) {
            if ($mergedDetail->status == 5 || $mergedDetail->status == 6 || $mergedDetail->status == 7) {
                $count_cancle++;
            }
        }

        $cancel_alert = 0;
        $timeline = Activity::where([['log_name', 'MemberCourses'], ['subject_id', $id]])->orderBy('id', 'DESC')->paginate(150);
        //  $data = MemberCourseDetails::select('status','student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note','files')->where('member_course_id', $id)->orderBy('id', 'ASC')->paginate(30);
        return view('management.views.member_course_details.show_course_details', compact('data', 'count_cancle', 'cancel_alert', 'timeline', 'mergedDetails'));
    }

    public function default_member_course_details($id)
    {
        $data = DefaultMemberCourse::withTrashed()->where('member_course_id', $id)->first();

        $timeline = Activity::where([['log_name', 'DefaultMemberCourses'], ['subject_id', $data->id]])->orderBy('id', 'DESC')->paginate(150);
        //  $data = MemberCourseDetails::select('status','student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note','files')->where('member_course_id', $id)->orderBy('id', 'ASC')->paginate(30);
        return view('management.views.member_course_details.show_default_course_details', compact('data', 'timeline'));
    }

    public function delete_session(Request $request)
    {
        $session = MemberCourseDetails::select('id', 'status')->findOrFail($request->session_id);
        if (!in_array($session->status, ['4', '8'])) {
            $session->forceDelete();
            session()->flash('success', "Session Deleted Successfully");
            return redirect()->back();
        } else {
            session()->flash('danger', "Can't Delete This Session");
            return redirect()->back();
        }
    }

    public function history_getdetails(Request $request)
    {
        // return $request;
        $sliderDelete = Activity::where('id', $request->id)->get()->first();

        $val = $sliderDelete->changes();

        $de = '<table class="table table-striped table-bordered table-hover table-responsive ">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col" class="bg-primary text-white">Target </th>
                        <th scope="col" class="bg-danger text-white">Old Value </th>
                        <th scope="col" class="bg-success text-white">New value</th>
                        </tr>
                    </thead>
                    <tbody>';
        $counter = 1;
        foreach ($val['old'] as $attribute => $old) {
            $bb = $val['attributes'][$attribute];
            if ($attribute == "status") {
                $old = getStatusBadge($old);
                $bb = getStatusBadge($bb);
            }
            $de .= "<tr>
                        <th scope='row'>" . $counter++ . "</th>
                        <td><b>$attribute</b></td>
                        <td>$old</td>
                        <td>" . $bb . "</td>
                        </tr>";
        }

        $de .= "</tbody>
                    </table>
                    ";
        return response()->json([
            "status" => '1',
            "msg" => $de
        ]);
    }
}
