<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Course;
use App\Models\Teacher;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class GroupController extends Controller
{
    private $resources = 'groups';
    private $resource = [
        'route' => 'management.groups',
        'view' => "groups",
        'icon' => "user-secret",
        'title' => "groups",
        'action' => "",
        'header' => "groups"
    ];

    public function index()
    {
        $resource = $this->resource;

        $data = GroupSessions::with('teacher')->paginate(150);
        return view('management.views.' . $resource['view'] . '.index', compact('data', 'resource'));
    }

    public function create()
    {
        $resource = $this->resource;
        $courses = Course::select('id', 'name')->get();
        $teachers = Teacher::select('id', 'first_name', 'last_name')->get();
        $students = FamilyMembers::select('id', 'name', 'parent_id')->with('parent')->get();
        return view('management.views.' . $resource['view'] . '.create', compact('courses', 'teachers', 'students'));
    }

    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'name' => 'required|string',
            'course_id' => 'required|numeric',
            'teacher' => 'required|numeric',
            'students' => 'required|array|min:1',
            'start_date' => 'required|after:yesterday',
            'schedule'  => 'required|array',
            's_hour_rate'   => 'required|numeric',
            't_hour_rate'   => 'required|numeric',
            'suggested_total_hours'   => 'required|numeric',
        ]);
        try {
            DB::beginTransaction();

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            $total_member_course_price = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(',', $date);
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }

            // return $request->schedule;
            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($request->schedule as $index2 => $sched) {
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'something went wrong times field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'something went wrong duration field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }
                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains == true) {
                            if ($request->suggested_total_hours != null && ($request->suggested_total_hours * 60) > $total_member_course_duration) {

                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                $total_member_course_duration += $sched['duration'];
                            }
                        }
                    }
                }
            }
            if (count($final_schedual) <= 0) {
                session()->flash('danger', 'something wrong you must select at least one day from schedule');
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (GroupSessions::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }


            // create member course
            // $inputs = $request->only(['name', 'start_date', 't_hour_rate', 'students', 's_hour_rate', 'course_id']);
            
            
            // $inputs['serial'] = $serialNumber__course;
            // $inputs['total_hours'] = $request['suggested_total_hours'];
            // $inputs['teacher_id'] = $request['teacher'];
            // $inputs['status'] = 0;


            // return $inputs; 
            $newGroup = GroupSessions::create([
            // $newGroup = GroupSessions::create([
                "serial"        => $serialNumber__course,
                "name"          => $request->name,
                "start_date"    => $request->start_date,
                "total_hours"   => $request->suggested_total_hours,
                "course_id"     => $request->course_id,
                "teacher_id"    => $request->teacher,
                "students"      => $request->students,
                "t_hour_rate"   => $request->t_hour_rate,
                "s_hour_rate"   => $request->s_hour_rate,
                "status"        => 0,
            ]);

            $originalArray = $request->schedule;
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $newGroup->schedule = $filteredArray;
            $newGroup->save();




            DB::commit();
            return redirect()->route('management.groups.index')->with('success', 'Group Created Successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
            // return redirect()->back()->with('danger', "something is wrong, try again later");
        }
    }

    public function show($id)
    {
        //
    }

    public function getTimetable(Request $request)
    {
        $id = $request->id;
        $type = $request->type;

        if ($type == '1') {
            // is time table
            $data = GroupSessions::select('schedule')->find($id);
            $schedule = json_decode($data->schedule);
            return  response()->json($schedule);
        } 
        if ($type == '2') {
            // is schedule
            $data = GroupSessions::select('students')->find($id);
            $dd = '';
            $counter = 1;
            if (is_null($data->students)) {
                $dd = '<tr><td colspan="3">No Students added</td></tr>';
            } else {

                foreach ($data->students as $key => $value) {
                    $dd.= "<tr><td> ".$counter++ ." </td><td> ". student_name($value) ." </td><td><button>click</button></td></tr>";
                }
            }

            return  response()->json([
                "status" =>1,
                "msg" =>$dd
            ]);
        }
        
        
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
