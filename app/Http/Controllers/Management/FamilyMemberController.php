<?php

namespace App\Http\Controllers\Management;

use Exception;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Language;
use Carbon\CarbonPeriod;
use App\Models\Stopstudent;
use App\Models\Certificates;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Cancel_request;
use App\Exports\StudentsExport;
use Illuminate\Support\Facades\DB;
use App\Models\DefaultMemberCourse;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;


class FamilyMemberController extends Controller
{

    private $resources = 'members';
    private $resource = [
        'route' => 'management.members',
        'view' => "members",
        'icon' => "user-secret",
        'title' => "Families Members",
        'action' => "",
        'header' => "Families Members"
    ];

    public function index()
    {
        $data['Active'] = FamilyMembers::where('status', 'Active')->orderBy('name', 'asc')->orderBy('id')->paginate(50);
        $resource = $this->resource;
        $titleOfTable = "Active Students";


        // return $data;
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
        //        return $data = FamilyMembers::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        // $data = FamilyMembers::orderBy('id', 'DESC')->with('parent')->paginate(100);
        // $resource = $this->resource;

    }

    public function studentScope($id)
    {
        if ($id == 'SoftDelete') {
            $data['Active'] = FamilyMembers::onlyTrashed()->orderBy('id')->paginate(50);
            $titleOfTable = "Deleted Students";
        } else {
            $titleOfTable = $id . " Students";
            $data['Active'] = FamilyMembers::where('status', $id)->orderBy('id')->paginate(50);
        }
        $resource = $this->resource;

        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function export_transaction()
    {
        return Excel::download(new StudentsExport(), 'Students.xlsx');
    }

    // public function oneScope($id)
    // {
    //     if ($id == 'SoftDelete') {
    //         $data['Active'] = FamilyMembers::onlyTrashed()->orderBy('id')->paginate(50);
    //         $titleOfTable = "Deleted Families";
    //     } else {
    //         $titleOfTable = $id . " Families";
    //         $data['Active'] = FamilyMembers::where('status', $id)->orderBy('id')->paginate(50);
    //     }
    //     $resource = $this->resource;
    //     return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    // }

    public function activate($id)
    {
        $data = FamilyMembers::findOrFail($id);
        $data->update(['status' => 'Active']);
        Stopstudent::where(['student_id' => $id, 'status' => '1'])->update(['status' => '2']);
        session()->flash('success', "Stop successfully");
        return redirect()->back();
    }

    public function update(Request $request, $user, $id)
    {
        $request->validate([
            'name' => 'required',
            'name_ar' => 'nullable|string',
            'language' => 'required|numeric',
            'age' => 'required|numeric',
            'gender' => 'required',
            'teacher_note' => 'nullable',
            'admin_note' => 'nullable',
        ]);

        //        return $request;
        $item = FamilyMembers::find($id);
        // $inputs = $request->all();
        $inputs = $request->only(['name','name_ar', 'language', 'age', 'gender', 'teacher_note', 'admin_note']);


        //        $inputs['parent_id'] = $user;
        $item->update($inputs);

        session()->flash('success', "Edit successfully");

        return redirect()->route('management.families.showy', $user);
    }


    public function destroy($id)
    {


        $student = FamilyMembers::withTrashed()->find($id);

        if (is_null($student->deleted_at)) {
            $student->delete();
            $student->courses()->delete();
            $deletedIds = MemberCourseDetails::where('student_id', $id)->pluck('id');

            MemberCourseDetails::where('student_id', $id)->delete();
            Cancel_request::whereIn('class_id', $deletedIds)->delete();
            session()->flash('success', "Deleted successfully");
        } else {
            $student->forceDelete();
            $student->courses()->forceDelete();
            MemberCourseDetails::where('student_id', $id)->forceDelete();

            session()->flash('success', "Force delete successfully");
        }
        return back();
    }

    public function restore($id)
    {
        $student = FamilyMembers::withTrashed()->find($id)->restore();
        session()->flash('success', "Restored successfully");
        return redirect()->back();
    }

    public function create_certificate(Request $request)
    {
        try {
            // dd($request);
            DB::beginTransaction();
            DB::table('certificates')->insert([
                'family_member_id' => $request->input('family_member_id'),
                'member_course_id' => $request->input('member_course_id'),
                'teacher_id' => $request->input('teacher_id'),
                'teacher_name' => $request->input('teacher_name'),
                'student_name' => $request->input('student_name'),
                'description' => $request->input('description'),
                'date_certificate' => $request->input('date_certificate'),
            ]);
            DB::commit();
            session()->flash('success', "Successfully Create Certificates");
            return redirect()->route('management.members.show');
        } catch (Exception $e) {
            DB::rollback();
            return back()->with(['error' => $e->getMessage()]);
        }
    }

    public function upload_certificate(Request $request)
    {
        try {
            if ($request->hasFile('fileInput')) {
                $file = $request->file('fileInput');
                $filename = $file->getClientOriginalName();
                $folderName = 'certificates';

                // استخدام storeAs لتحديد اسم الفولدر واسم الصورة
                $path = $file->storeAs($folderName, $filename, 'public');

                DB::beginTransaction();
                DB::table('certificates')->insert([
                    'family_member_id' => $request->input('family_member_id'),
                    'member_course_id' => $request->input('member_course_id'),
                    'description' => $request->input('description'),
                    'date_certificate' => $request->input('date_certificate'),
                    'type' => '2',
                    'image' => $path, // استخدام المسار الذي تم إرجاعه بواسطة storeAs
                ]);
                DB::commit();
                session()->flash('success', "Successfully Create Certificates");
                return redirect()->route('management.members.show');
            } else {
                return back()->with(['error' => 'يجب تحديد ملف']);
            }
        } catch (Exception $e) {
            DB::rollback();
            return back()->with(['error' => $e->getMessage()]);
        }
    }


    public function certificates_student(Request $request)
    {
        // استرجاع جميع الشهادات المتعلقة بنفس الكورس
        $certificates = Certificates::where('member_course_id', $request->id)->get();

        $counter = 1;
        $de = '';
        foreach ($certificates as $certificate) {
            $de .= "<tr>
            <td>" . $counter . "</td>
            <td>
                Certificate " . $counter++ . "
            </td>
            <td>";

            // افحص قيمة حقل type وقم بتوليد الزر وفقًا للقيمة المحددة
            if ($certificate->type == 1) {
                $de .= "<a href='" . route('management.pdf-exeport', ['id' => $certificate->id]) . "' class='btn btn-label-primary' ><i class='fa-regular fa-eye me-1'></i> Show</a>";
            } else {
                // استخدم route() أو أي رابط آخر لعرض الصورة
                // $de .= "<a href='" . route('management.image.show', ['id' => $certificate->id]) . "' class='btn btn-label-primary'><i class='fa-regular fa-eye me-1'></i> Show</a>";
                $de .= "<a href='" . URL::asset('storage/' . $certificate->image) . "' class='btn btn-label-primary' target='_blank'><i class='fa-regular fa-eye me-1'></i> Show</a>";
            }

            $de .= "</td>
        </tr>";
        }

        return response()->json([
            "status" => '1',
            "msg" => $de
        ]);
    }

    public function store_stop(Request $request, $id)
    {
        // return $request;
        try {
            DB::beginTransaction();
            $request->validate([
                'note' => 'required|string',
                'date' => 'nullable',
            ]);

            $data = FamilyMembers::findOrFail($id);
            $data->update(['status' => 'Suspended']);
            $courses = MemberCourse::whereIn('status', ['0', '1', '2'])->where('family_member_id', $id)->get();
            $course_status = [];
            $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
            foreach ($courses as $course) {
                array_push($course_status, [$course->id => $course->status]);
                $courseObject = MemberCourse::find($course->id);
                if ($course->status == '0') {
                    $courseObject->update(['status' => '3', 'stop_at' => $today]);
                } else if ($course->status == '1') {
                    $courseObject->update(['status' => '3', 'stop_at' => $today]);
                } else {
                    $courseObject->update(['status' => '4', 'stop_at' => $today]);
                }
                MemberCourseDetails::where([['status', '1'], ['member_course_id', $course->id]])->forceDelete();
            }

            Stopstudent::create([
                'parent_id' => $data->parent->id,
                'student_id' => $id,
                'user_id' => Auth::user()->id,
                'courses_status' => $course_status,
                'returned_at' => $request->date,
                'note' => $request->note
            ]);

            DB::commit();
            session()->flash('success', "Stop successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            // session()->flash('danger', "Error, try again");
            session()->flash('danger', "$e");
            return redirect()->back();
        }
    }

    public function store_stop_member(Request $request, $id)
    {
        // return $request;
        try {
            DB::beginTransaction();
            $request->validate([
                'note' => 'required|string',
            ]);

            $data = FamilyMembers::findOrFail($id);
            $data->update(['status' => 'Stopped']);
            $courses = MemberCourse::whereIn('status', ['0', '1', '2'])->where('family_member_id', $id)->get();
            $course_status = [];
            $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
            foreach ($courses as $course) {
                array_push($course_status, [$course->id => $course->status]);
                $courseObject = MemberCourse::find($course->id);
                if ($course->status == '0') {
                    $courseObject->update(['status' => '3', 'stop_at' => $today]);
                } else if ($course->status == '1') {
                    $courseObject->update(['status' => '3', 'stop_at' => $today]);
                } else {
                    $courseObject->update(['status' => '4', 'stop_at' => $today]);
                }
                MemberCourseDetails::where([['status', '1'], ['member_course_id', $course->id]])->forceDelete();
            }
            Stopstudent::create([
                'parent_id' => $data->parent->id,
                'student_id' => $id,
                'user_id' => Auth::user()->id,
                'courses_status' => $course_status,
                'returned_at' => $request->date,
                'note' => $request->note
            ]);

            DB::commit();
            session()->flash('success', "Stopped successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            // session()->flash('danger', "Error, try again");
            session()->flash('danger', "$e");
            return redirect()->back();
        }
    }

    public function create($id)
    {

        $resource = $this->resource;
        $parent_id = $id;
        $resource['action'] = 'Create Child';
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $courses = Course::select('id', 'name')->get();
        $teachers = Teacher::select('id', 'last_name', 'first_name')->get();

        return view('management.views.' . $this->resource['view'] . '.create', compact('resource', 'parent_id', 'languages', 'courses', 'teachers'));
    }

    // suspend

    public function store(Request $request, $id)
    {
        try {

            $request->validate([
                'name' => 'required|string',
                'name_ar' => 'nullable|string',
                'language' => 'required|numeric',
                'age' => 'required|numeric',
                'gender' => 'required|string',
                'teacher_note' => 'nullable|string',
                'admin_note' => 'nullable|string',
            ]);
            $pare=Student::find($id);
            $inputs = $request->only(['name','name_ar', 'language', 'age', 'gender', 'teacher_note', 'admin_note']);
            $inputs['parent_id'] = $id;


            DB::beginTransaction();
            $memebrs = FamilyMembers::create($inputs);
            $memebrs->update(['status' =>  $pare->status]);
            if ($request->has('hasTrial') and $request->hasTrial == 'on') {

                $request->validate([
                    'date' => 'required|date',
                    'time' => 'required',
                    'teacher_id' => 'required|numeric',
                    'duration' => 'required|numeric',
                    'active_course' => 'required|numeric',
                    'accounting_statement' => 'required|numeric', # 1-> paid ** 2-> paid if contaunio ** 3-> free
                ]);
                $trailinputs['active_course_id'] = $request->active_course;

                $date = date("Y-m-d", strtotime($request['date'])); # student date
                $date1 = $request['date']; # student date
                $start_time2 = $request['time']; # student time
                $start_time = date("H:i", strtotime($request['time'])); # student time

                $end_time = Carbon::parse($start_time)->addMinutes($request['duration']);

                $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
                $parent_tz = parent_tz($id); # get parent tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $start_time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $teacher_id = $request['teacher_id'];
                $duration = $request['duration'];
                // $checkTeacher = checkAvailablitiyTeacher($teacher_time,$duration,8);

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

                $checkTeacher = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $check_sessions);

                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $trailinputs['parent_id'] = $id;
                    $trailinputs['student_id'] = $memebrs->id;
                    $trailinputs['teacher_id'] = $teacher_id;
                    $trailinputs['user_id'] = Auth::user()->id;
                    $trailinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                    $trailinputs['student_date'] = $date;
                    $trailinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                    $trailinputs['admin_time'] = date('H:i', strtotime($system_time));
                    $trailinputs['student_time'] = $start_time;
                    $trailinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                    $trailinputs['duration'] = $duration;
                    $trailinputs['status'] = 1;
                    $trailinputs['type'] = 2; # 1 => Class || 2 => Trial
                    $trailinputs['class_status'] = 1; # Status of payment (course status)
                    $trailinputs['accounting_statement'] = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    MemberCourseDetails::create($trailinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', $checkTeacher[1]['sessions'][0] ?? $checkTeacher[2]['courses'][0]);

                    return redirect()->route('management.members.create', $id)->withInput();
                }
            }


            DB::commit();
            session()->flash('success', "Added successfully");
            return redirect()->route('management.families.showy', $id);
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "Something is wrong try");
            return redirect()->route('management.families.showy', $id);
        }
    }
    // applySuspend

    public function suspend($user_id, $student_id)
    {
        $parent_id = $user_id;
        $UserInfo = FamilyMembers::findOrFail($student_id);
        $data['UserInfo'] = $UserInfo;
        // $data['UserCourses'] = $UserInfo->courses()->where('status',1)->get();
        $resource = $this->resource;
        $resource['action'] = 'Suspend';
        return view('management.views.' . $this->resources . '.suspend', compact('data', 'resource', 'parent_id'));
    }

    public function applySuspend(Request $request, $user_id, $student_id)
    {
        // return $request->all();
        $student = FamilyMembers::find($student_id);
        if (count($student->courses) != 0) {

            foreach ($student->courses as $student_course) {
                $array_of_days = [];
                // return $student_course->member_course_details;


                // start here


                $member_course = MemberCourse::find($student_course->id);
                $parent = Student::find($student_course->parent_id);
                $parent_total_hours = $parent->total_hour;
                $parent_hour_rate = $parent->hour_rate;
                $returnDate = Carbon::createFromFormat('Y-m-d', $request['return_date']);
                $dateRange = CarbonPeriod::create($returnDate->format('Y-m-d'), $returnDate->addMonth(1)->format('Y-m-d'));
                $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
                $arry_of_dates = [];
                $new_array = [];
                $final_schedual = [];
                $total_member_course_duration = 0;
                $total_old_member_course_duration = 0;
                $total_member_course_price = 0;
                // $schedule=$student_course->schedule;
                $schedule = json_decode($student_course->schedule, true);
                $today = Carbon::now()->format('Y-m-d');

                foreach ($member_course->member_course_details as $index0 => $member_course_detail) {

                    $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
                    $member_course_detail_date = Carbon::parse($member_course_detail_date);
                    if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                        // $total_member_course_duration +=$member_course_detail->duration;
                        $total_old_member_course_duration += $member_course_detail->duration;
                    } else {
                        // if(count($schedule)>0){
                        //     foreach($schedule as $schedule_item){
                        //         $contains = str_contains( $schedule_item['value'] ,$member_course_detail->day);
                        //         if($contains==true){
                        //             return $member_course_detail->day;
                        //         }elseif($contains==false){
                        //             $schedule[$index0]['value'] = $member_course_detail->day;
                        //             // $schedule[$index0]['date'] = $member_course_detail->date;
                        //             $schedule[$index0]['duration'] = $member_course_detail->duration;
                        //             $schedule[$index0]['time'] = $member_course_detail->time;
                        //         }
                        //     }
                        // }else{
                        //     // return 'here';
                        //     $schedule[$index0]['value'] = $member_course_detail->day;
                        //     // $schedule[$index0]['date'] = $member_course_detail->date;
                        //     $schedule[$index0]['duration'] = $member_course_detail->duration;
                        //     $schedule[$index0]['time'] = $member_course_detail->time;
                        // }

                    }
                }
                // return $schedule;
                $request->schedule = $schedule;
                $request->suggested_total_hours = $member_course->total_hours;
                // return $total_member_course_duration;
                // return $total_old_member_course_duration;
                foreach ($dates as $index => $date) {
                    $first_section = explode(',', $date);
                    $date = explode(' ', $first_section[0]);
                    $arry_of_dates[$index]['date'] = $date[0];
                    $arry_of_dates[$index]['name'] = $date[1];
                }

                // return $request->schedule ;
                // return $arry_of_dates ;

                $request_suggested_total_hours = $request->suggested_total_hours;
                // return $total_member_course_duration;
                $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;
                //    return $total_suggested_total_hours_after_edits;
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
                                // return 'true';
                                if ($request->suggested_total_hours != null) {
                                    // return 'true';

                                    // $request_suggested_total_hours=$request->suggested_total_hours;
                                    // $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) -$total_member_course_duration;
                                    //   return  $total_member_course_duration;
                                    // if(($request->suggested_total_hours * 60) >$total_member_course_duration){
                                    if ($total_suggested_total_hours_after_edits > $total_member_course_duration) {
                                        // return 'true';
                                        // return $total_suggested_total_hours_after_edits;
                                        // $new_array[]=$arry_of_date['date'];
                                        $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                        $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                        $final_schedual[$index1]['time'] = $sched['time'];
                                        $final_schedual[$index1]['duration'] = $sched['duration'];
                                        $total_member_course_duration += $sched['duration'];
                                    } else {
                                        // return $index2;
                                        // return $total_member_course_duration;
                                    }
                                } else {
                                    // $final_schedual[$index1]['date']=$arry_of_date['date'];
                                    // $final_schedual[$index1]['name']=$arry_of_date['name'];
                                    // $final_schedual[$index1]['time']=$sched['time'];
                                    // $final_schedual[$index1]['duration']=$sched['duration'];
                                    // $total_member_course_duration +=$sched['duration'];
                                }
                            } elseif ($contains == false) {
                            }
                        } else {

                            // return 'false';

                        }
                    }
                }
                // return $new_array;
                // return  $total_member_course_duration;
                $final_schedual;
                if (count($final_schedual) <= 0) {
                    return back()->withErrors('somting went wrong you must select at least one day from Schedule ')->withInput();
                }
                // return $total_old_member_course_duration;
                $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);
                // validation for total_member_course_hours
                $parent_member_courses = $parent->member_course()->where('status', 1)->get();
                $total_used_hours_of_parent_member_courses = 0;
                foreach ($parent_member_courses as $parent_member_course) {
                    if ($parent_member_course->id != $member_course->id) {
                        $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
                    }
                }
                //  $total_used_hours_of_parent_member_courses;
                $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
                //  $total_unused_hours_of_parent_member_courses;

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

                                // return $memMemberCourse;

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
                // $inputs['total_hours'] = $total_member_course_hours;
                // $inputs['price'] = $total_member_course_price;
                // $inputs['start_date'] = $request['start_date'];
                // $inputs['family_member_id'] = $student_id;
                // $inputs['teacher_id'] = $request['teacher_id'];
                // $inputs['course_id'] = $request['course_id'];
                // $inputs['parent_id'] = $parent->id;
                // $inputs['status'] = 1;

                // $member_course->update($inputs);
                // $member_course = MemberCourse::create($inputs);

                // $member_course->schedule = $request['schedule'];
                // $member_course->save();
                $today = Carbon::now()->format('Y-m-d');
                foreach ($member_course->member_course_details as $member_course_detail) {
                    $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
                    $member_course_detail_date = Carbon::parse($member_course_detail_date);
                    if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                        // return 'here 1';
                    } else {
                        // $member_course_detail->forceDelete();
                        $member_course_detail->delete();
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
                session()->flash('success', __('dashboard.updated'));
                return redirect()->route('management.members.show', $user_id);
                // end here
            }
        } else {
            session()->flash('success', "there is no courses for student " . $student->name . " to suspend ");
            return redirect()->route('management.members.index', $user_id);
        }
    }

    public function show($id)
    {

        $UserInfo = FamilyMembers::withTrashed()->with(
            ['courses' => function ($query) {
                $query->withTrashed()->orderBy('id', 'desc')->get();
            }]
        )->findOrFail($id);
        $data = $UserInfo;
        $resource = $this->resource;

        $resource['action'] = 'Show';

        $trials = MemberCourseDetails::withTrashed()->where([['student_id', $data->id], ['type', '2']])->get();

        // $certificates = Certificates::where('member_course_id', $data->id)->get();
        $datas = Student::withTrashed()->with('familyMembers')->find($UserInfo->parent_id);
        $datas = $datas->familyMembers->filter(function ($familyMember) use ($id) {
            return $familyMember->id != $id;
        });
        return view('management.views.' . $this->resources . '.show', compact('data','datas', 'resource', 'trials'));
    }

    public function member_courses($id)
    {
        $UserInfo = FamilyMembers::findOrFail($id);
        // $familyMembers = FamilyMembers::where( 'parent_id', $UserInfo->parent_id)->get()->except($id);
        $data['UserInfo'] = $UserInfo;
        $data['UserCourses'] = $UserInfo->courses()->where('status', 1)->get();
        $resource = $this->resource;
        $resource['action'] = 'Show ';
        // return $data['UserInfo']->parent;

        // $total_invoice = DB::table('invoices')->where('student_id',$id)->get();

        return view('management.views.' . $this->resources . '.courses', compact('data', 'resource'));
    }

    public function edit($user, $id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $familyMember = FamilyMembers::findOrFail($id);
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $courses = Course::select('id', 'name')->get();

        $parent_id = $user;
        $item = $familyMember;
        return view('management.views.' . $this->resource['view'] . '.edit', compact('item', 'parent_id', 'resource', 'languages', 'courses'));
    }
}
