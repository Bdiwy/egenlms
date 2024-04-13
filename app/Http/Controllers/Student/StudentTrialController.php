<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Models\Course;
use App\Models\Country;
use App\Models\Student;
use App\Models\Language;
use App\Models\Timezone;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use Torann\GeoIP\Facades\GeoIP;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Management\TrialController;

class StudentTrialController extends Controller
{
    public function index(Request $request)
    {
        $languages = Language::all();
        $user = Auth::guard('student')->user();
        $courses = Course::all();
        $children = FamilyMembers::where('parent_id', $user->id)->get();

        $timezones = [];
        $ip = $request->ip();
        $location = GeoIP::getLocation($ip);
        $country_timezones = Timezone::where('country_id', $user->country)->get();
        $timezones[] = $location['timezone'];
        foreach ($country_timezones as $timezone) {
            $timezones[] = $timezone->name;
        }

        return view('student.views.request_trial', compact('languages', 'timezones', 'courses', 'children'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'request_type' => 'required|string',
                'date' => 'required|date',
                'time' => 'required|string',
                'timezone' => 'required|string',
                'duration' => 'required|string',
                'course' => 'required|string',

            ]);

            $parent_details = Auth::guard('student')->user();
            $trailinputs = [];
            if ($request->request_type == '1') {  // create new student
                $request->validate([
                    'name' => 'required|string',
                    'age' => 'required|string',
                    'language' => 'required|string',
                    'gender' => 'required|string',
                ]);
                $student = FamilyMembers::create([
                    'name' => $request->name,
                    'age' => $request->age,
                    'gender' => $request->gender,
                    'language' => $request->language,
                    'parent_id' => $parent_details->id,
                    'status' => "Active",
                ]);
                $trailinputs['student_id'] = $student->id;
            } else if ($request->request_type == '2') {  //choose student
                $request->validate([
                    'student_id' => 'required|string',
                ]);
                $trailinputs['student_id'] = $request->student_id;
            }

            // Create Carbon instances
            $selectedDateTime = Carbon::parse("$request->date $request->time");
            $minDateTime = Carbon::now(parent_tz($parent_details->id))->addHours(24);

            // Check if the selected date and time are at least 24 hours from now
            if ($selectedDateTime->lessThanOrEqualTo($minDateTime)) {
                // DB::rollBack();
                session()->flash('danger', "The date and time must be at least 24 hours from now.");
                return redirect()->back()->withInput();
            }


            $date = date("Y-m-d", strtotime($request['date'])); # student date
            $start_time = date("H:i", strtotime($request['time'])); # student time

            $parent_tz = parent_tz($parent_details->id); # get parent tz from DB
            $system_tz = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $start_time")); # date time to run in the function to get teacher time when equal student time
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

            $teacher_id = $request['teacher_id'];
            $duration = $request['duration'];

            $trailinputs['parent_id'] = $parent_details->id;
            $trailinputs['teacher_id'] = $teacher_id;
            $trailinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
            $trailinputs['student_date'] = $date;
            $trailinputs['teacher_date'] = null;
            $trailinputs['admin_time'] = date('H:i', strtotime($system_time));
            $trailinputs['student_time'] = $start_time;
            $trailinputs['teacher_time'] = null;
            $trailinputs['duration'] = $duration;
            $trailinputs['status'] = 1;
            $trailinputs['type'] = 2; # 1 => Class || 2 => Trial
            $trailinputs['class_status'] = 0; # Status of payment (course status)
            $trailinputs['active_course_id'] = $request->course; # Status of payment (course status)
            $trailinputs['accounting_statement'] = 2; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
            MemberCourseDetails::create($trailinputs);
            Student::find(Auth::guard('student')->user()->id)->update(['timezone' => $request->timezone]);
            $datet = date('Y-m-d', strtotime($system_time));
            $datetim = date('H:i', strtotime($system_time));

            $dataSender = "New Trial Request\n\nParent Name: *$parent_details->first_name*\nStudent name: *$request->name*\nTrial Date: *$datet*\nTrail Time: *$datetim*\n\n*In Management Time*";
            $this->whatsappSender([system_details()->group_id], $dataSender);

            DB::commit();
            session()->flash('success', "Trial Request Successful");
            return redirect()->route('student.home');
        } catch (\Exception $e) {

            DB::rollBack();
            session()->flash('danger', $e->getMessage());
            return redirect()->back();
        }
    }
}
