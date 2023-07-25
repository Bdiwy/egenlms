<?php

namespace App\Http\Controllers\Management;

use DateTime;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Language;
use Carbon\CarbonPeriod;
use Illuminate\Support\Str;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;

use App\Traits\CheckInvoice;

use Illuminate\Support\Facades\Storage;

class MemberCourseController extends Controller
{

    use CheckInvoice;


    private $resources = 'member_courses';
    private $resource = [
        'route' => 'management.members.member_courses',
        'view' => "member_courses",
        'icon' => "user-secret",
        'title' => "Families Members Courses",
        'action' => "",
        'header' => "Families Members Courses"
    ];

    public function index($user, $id)
    {
        // return $user ;
//        return $data = MemberCourse::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = MemberCourse::where('family_member_id',$id)->orderBy('id', 'DESC')->with(
            ['course' => function ($query) {
            $query->get('name');
        },'teacher' => function ($query) {
            $query->get('first_name');
        },'family_member' => function ($query) {
            $query->get('name');
        }])->paginate(100);
        $resource = $this->resource;
        return view('management.views.'.$this->resource['view'] .'.index',compact('data', 'resource'));
    }


    public function indexFamilyMemberCourses()
    {
        // return $user ;
//        return $data = MemberCourse::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = MemberCourse::orderBy('id', 'DESC')->with(
            ['course' => function ($query) {
            $query->get('name');
        },'teacher' => function ($query) {
            $query->get('first_name');
        },'family_member' => function ($query) {
            $query->get('name');
        }])->paginate(100);
        $resource = $this->resource;
        return view('management.views.'.$this->resource['view'] .'.index',compact('data', 'resource'));
    }


    // FamilyMemberCoursesByParent
    public function FamilyMemberCoursesByParent(Request $request)
    {
        if($request->student_id)
        {
            $student_id= $request->student_id;
            $currency = Student::whereIn('id',$student_id)->first()->currency;
            $data=MemberCourse::whereIn('parent_id',$student_id)->get();
        }else{
            $data=MemberCourse::all();
            $currency = null;
        }

        foreach($data as $item){
            $item->name = $item->course->name .' ( for student : '. $item->family_member->name.' )' ;
        }
         return response()->json(['currency'=>$currency,'data'=>$data]);
    }

    // CalculateFamilyMemberCoursesTotalPrice
    public function CalculateFamilyMemberCoursesTotalPrice(Request $request)
    {
        if($request->member_courses_id)
        {
            $member_courses_id= $request->member_courses_id;
            $data=MemberCourse::whereIn('id',$member_courses_id)->get()->sum('price');
        }else{
            $data=0;
        }
         return response()->json($data);
    }

    public function create($id , $family_member_id)
    {

        $resource = $this->resource;
        $parent_id = $id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($family_member_id);
        $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status','Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count =$parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count );
        $hours_average= $parent_total_hours/$parent_family_member_count;
        $parent_member_courses = $parent->member_course()->where('status',1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach($parent_member_courses as $parent_member_course)
        {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses ;
        // return$hours_average;
        return view('management.views.'.$this->resource['view'].'.create',compact('resource','parent_id','hours_average','parent','languages','courses','teachers','item','available_hours_count'));

    }



    public function store(Request $request, $id ,$student_id)
    {

        $student = FamilyMembers::find($student_id);
        $request->validate([
            'start_date' => 'required|after:yesterday',
            'suggested_total_hours' => 'required|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            // 'value.*' => 'required',
        ]);
        // return  $request->schedule;
        $parent = Student::find($id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        // $date_after_one_months = Carbon::now()->addMonth(1);
        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']);
        $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d'));
        $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
        $arry_of_dates=[];
        $final_schedual=[];
        $total_member_course_duration = 0;
        $total_member_course_price = 0;
        foreach($dates as $index=> $date){
            $first_section = explode(',', $date);
            $date = explode(' ', $first_section[0]);
            $arry_of_dates[$index]['date'] =$date[0];
            $arry_of_dates[$index]['name'] =$date[1];

        }

        // return $request->schedule;
        foreach($arry_of_dates as $index1=>$arry_of_date){
            foreach($request->schedule as $index2 => $sched){
                // return $sched['value'];
                    if(isset($sched['value']))
                    {

                        if(!$sched['time'])
                        {
                            return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if(!$sched['duration'])
                        {
                            return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }


                        $contains = str_contains( $sched['value'] ,$arry_of_date['name']);
                        if($contains==true)
                        {

                            if($request->suggested_total_hours!=null){

                                if(($request->suggested_total_hours * 60) >$total_member_course_duration){
                                    $final_schedual[$index1]['date']=$arry_of_date['date'];
                                    $final_schedual[$index1]['name']=$arry_of_date['name'];
                                    $final_schedual[$index1]['time']=$sched['time'];
                                    $final_schedual[$index1]['duration']=$sched['duration'];
                                    $total_member_course_duration +=$sched['duration'];
                                }else{

                                }



                            }else{
                                    $final_schedual[$index1]['date']=$arry_of_date['date'];
                                    $final_schedual[$index1]['name']=$arry_of_date['name'];
                                    $final_schedual[$index1]['time']=$sched['time'];
                                    $final_schedual[$index1]['duration']=$sched['duration'];
                                    $total_member_course_duration +=$sched['duration'];
                            }


                        }elseif($contains==false){

                        }

                    }else{

                    }

            }
        }
        if(count($final_schedual)<=0)
        {

            return back()->withErrors('somting went wrong you must select at least one day from Schedule ')->withInput();

        }
        // return ($request->suggested_total_hours * 60);
        // return $total_member_course_duration ;
        // return $final_schedual;

        $total_member_course_hours = ( $total_member_course_duration /60) ;



        // validation for total_member_course_hours

        $parent_member_courses = $parent->member_course()->where('status',1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach($parent_member_courses as $parent_member_course)
        {
            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses ;
        if(($total_member_course_hours > $total_unused_hours_of_parent_member_courses))
        {
            // validation false

            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        $total_member_course_price = $parent_hour_rate * $total_member_course_hours ;
        // return $hours = intdiv($total_member_course_duration, 60).':'. ($total_member_course_duration % 60);

        // return $final_schedual;


        $inputs = $request->only(['duration','teacher_id','course_id']);


        foreach($final_schedual as $schedual_item){
             $schedual_item;
        $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
        $date =  date("Y-m-d", strtotime($schedual_item['date']));
        $time =  date("H:i", strtotime($schedual_item['time']));
        $date_time= date('Y-m-d H:i:s', strtotime("$date $time"));
            // return $End_Date = Carbon::parse($new_date);
            //   return  $schedual_item['duration'];
        $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
        $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
        $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
        $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date,  'UTC');
        //
        $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
        $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
        //        $MemberCourseEnd->addHour();
        // check teacher doesn't have any active trial same time
         $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
            ->where('status', 1)
            // ->select('date','time', 'duration')
            ->get();
            foreach ($teacherMemberCourses as $teacherMemberCourse) {

                foreach ($teacherMemberCourse->member_course_details as $tecMemberCourses) {
                    // return $tecMemberCourses;
                    // $teacherMemberCoursesStart = $tecMemberCourses['date'];
                     $teacherMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$tecMemberCourses->date $tecMemberCourses->time"));
                      $teacherMemberCoursesStart = $this->convertTimeToUTCzone($teacherMemberCoursesStart, 'UTC');
                      $teacherMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $teacherMemberCoursesStart, 'UTC');
                    // $teacherMemberCoursesEnd = Carbon::parse($tecMemberCourses['start_date'])->addMinutes($tecMemberCourses['duration']);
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

                        //                dd($check);
                        session()->flash('danger', 'Teacher has another session in this time');
                        return back()->withInput();
                        // return redirect()->route('management.members.show', $id);
                    }
                }
            }


        $memberMemberCourses = MemberCourse::where('family_member_id', $student_id)
            ->where('status', 1)
            // ->select('date','time', 'duration')
            ->get();
            foreach ($memberMemberCourses as $memberMemberCourse) {
                foreach ($memberMemberCourse->member_course_details as $memMemberCourse) {
                    // $studentMemberCoursesStart = $memMemberCourse['start_date'];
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

                        //                dd($check);
                        session()->flash('danger', 'family member has another session in this time');
                        return back()->withInput();
                        // return redirect()->route('management.members.show', $id);
                    }
                }
            }

        }

// return $request['start_date'];
        // $inputs = $request->except('start_date');
        $inputs['total_hours'] = $total_member_course_hours;
        $inputs['price'] = $total_member_course_price;
        $inputs['start_date'] = $request['start_date'];
        $inputs['family_member_id'] = $student_id;
        $inputs['teacher_id'] = $request['teacher_id'];
        $inputs['course_id'] = $request['course_id'];
        $inputs['parent_id'] = $parent->id;
        $inputs['status'] = 1;
        $member_course = MemberCourse::create($inputs);
        $member_course->schedule = $request['schedule'];
        $member_course->save();
        // return $final_schedual ;

        if($request->createInvoice==1){
            // add invoice
            $this->createInvoice($parent->id ,$total_member_course_price, $student_id , $request['course_id'] , $member_course->id);
        }
        

        foreach($final_schedual as $item)
        {
            MemberCourseDetails ::create(
                ['member_course_id'=>$member_course->id,
                'day'=>$item['name'],
                'date'=>$item['date'],
                'time'=>$item['time'],
                'duration'=>$item['duration'],
                'status'=>'1',
                'type'=>'1']
            );
        }

        session()->flash('success', __('dashboard.created'));
        return redirect()->route('management.members.show', $student_id);


    }

    public function show($user_id ,$student_id ,$course_member_id)
    {
        $UserInfo = FamilyMembers::findOrFail($student_id);
        $CourseInfo = MemberCourse::findOrFail($course_member_id);
        $data['UserInfo'] = $UserInfo;
        $data['CourseInfo'] = $CourseInfo;
        $data['UserCourseDetails'] = $CourseInfo->member_course_details;
        $resource = $this->resource;
        $resource['action'] = 'Show';
        // return $data['UserInfo']->parent;
        return view('management.views.'.$this->resources.'.show',compact('data', 'resource' ));
    }


    public function member_courses($id)
    {
        $UserInfo = MemberCourse::findOrFail($id);
        // $familyMembers = MemberCourse::where( 'parent_id', $UserInfo->parent_id)->get()->except($id);
        $data['UserInfo'] = $UserInfo;
          $resource = $this->resource;
        $resource['action'] = 'Show ';
        // return $data['UserInfo']->parent;
        return view('management.views.'.$this->resources.'.courses',compact('data', 'resource'));
    }

    public function edit($user_id ,$student_id ,$course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status','Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count =$parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count );
        $hours_average= $parent_total_hours/$parent_family_member_count;
        $parent_member_courses = $parent->member_course()->where('status',1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach($parent_member_courses as $parent_member_course)
        {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses ;
        $resource['action'] = 'Edit';
        $array_of_days = [];
        foreach($memberCourse->member_course_details as $member_course_details_item)
        {
            if(!in_array($member_course_details_item->day, $array_of_days))
            {
                $array_of_days[] = $member_course_details_item->day;
            }

        }
         $array_of_days;
        return view('management.views.'.$this->resource['view'].'.edit',compact('resource','parent_id','hours_average','parent','languages','courses','teachers','item',
    'available_hours_count','memberCourse','array_of_days'));

    }

    public function update(Request $request, $id ,$student_id , $member_course_id)
    {
        $request->validate([
            'start_date' => 'required',
            'suggested_total_hours' => 'required|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
        ]);

        $member_course = MemberCourse::find($member_course_id);
        $memberCourseSchedule = json_decode($member_course->schedule, true);
        //   $request->all();
        // return $memberCourseSchedule;
        foreach($memberCourseSchedule as $member_course_index => $member_course_schedule){
            foreach($request->schedule as $request_index =>$request_schedule ){
                if($member_course_index == $request_index){
                    // return $request_index;
                    if(isset($member_course_schedule['value']) && isset($request_schedule['value'])){
                        // return 'true 1';
                        // there is a value in two cases
                        if(str_contains( $member_course_schedule['value'] ,$request_schedule['value'])){

                            if( $member_course_schedule['duration'] == $request_schedule['duration']){

                                if( $member_course_schedule['time'] == $request_schedule['time']){

                                }else{
                                    return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
                                }

                            }else{
                                return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
                            }

                        }else{
                            return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
                        }



                    }elseif(!isset($member_course_schedule['value']) && !isset($request_schedule['value'])){
                        // return 'true 2';
                        // there is now value in two cases

                        if( $member_course_schedule['duration'] == $request_schedule['duration']){

                                if( $member_course_schedule['time'] == $request_schedule['time']){

                                }else{
                                    return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
                                }

                        }else{
                            return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
                        }
                    }else{
                        // return 'false 1';
                        return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
                    }


                }else{

                }


            }
        }

        // return 'here 1';

        // chech if there is changes

        if($member_course->total_hours != $request->suggested_total_hours){
            // true
            // return 'here 1';
            return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
        }elseif(($member_course->start_date != $request->start_date)){
            // true
            // return 'here 2';
            return $this->updateIfChanges($request, $id ,$student_id , $member_course_id);
        }else{
            $inputs['family_member_id'] = $student_id;
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $inputs['parent_id'] = $id;
            $inputs['status'] = 1;
            $member_course->update($inputs);
            return redirect()->route('management.members.member_courses.index', [$id , $student_id ]);
        }
        // return 'here 3';

        // return 'here 2';

    }


    public function updateIfChanges( $request, $id ,$student_id , $member_course_id){
        // return $request;
        $student = FamilyMembers::find($student_id);
        $parent = Student::find($id);
        $member_course = MemberCourse::find($member_course_id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']);
        $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d'));
        $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
        $arry_of_dates=[];
        $final_schedual=[];
        $total_member_course_duration = 0;
        $total_old_member_course_duration = 0;
        $total_member_course_price = 0;


        $today = Carbon::now()->format('Y-m-d');
        foreach($member_course->member_course_details as $member_course_detail){
            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
            $member_course_detail_date = Carbon::parse($member_course_detail_date);
            if($member_course_detail_date->lessThanOrEqualTo($today)){
                // $total_member_course_duration +=$member_course_detail->duration;
                $total_old_member_course_duration +=$member_course_detail->duration;
            }else{
                // $member_course_detail->forceDelete();
            }

        }

        // return $total_member_course_duration;
        foreach($dates as $index=> $date){
            $first_section = explode(',', $date);
            $date = explode(' ', $first_section[0]);
            $arry_of_dates[$index]['date'] =$date[0];
            $arry_of_dates[$index]['name'] =$date[1];



        }

        $request_suggested_total_hours=$request->suggested_total_hours;

        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) -$total_old_member_course_duration;
        // return $dates ;
        foreach($arry_of_dates as $index1=>$arry_of_date){
            foreach($request->schedule as $index2 => $sched){
                    if(isset($sched['value']))
                    {
                        if(!$sched['time'])
                        {
                            return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }
                        if(!$sched['duration'])
                        {
                            return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }
                        $contains = str_contains( $sched['value'] ,$arry_of_date['name']);
                        if($contains==true)
                        {
                            if($request->suggested_total_hours!=null){
                                // $request_suggested_total_hours=$request->suggested_total_hours;
                                // $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) -$total_member_course_duration;
                                $total_member_course_duration;
                                // if(($request->suggested_total_hours * 60) >$total_member_course_duration){
                                if($total_suggested_total_hours_after_edits >$total_member_course_duration){
                                    $final_schedual[$index1]['date']=$arry_of_date['date'];
                                    $final_schedual[$index1]['name']=$arry_of_date['name'];
                                    $final_schedual[$index1]['time']=$sched['time'];
                                    $final_schedual[$index1]['duration']=$sched['duration'];
                                    $total_member_course_duration +=$sched['duration'];
                                }else{


                                }


                            }else{
                                    $final_schedual[$index1]['date']=$arry_of_date['date'];
                                    $final_schedual[$index1]['name']=$arry_of_date['name'];
                                    $final_schedual[$index1]['time']=$sched['time'];
                                    $final_schedual[$index1]['duration']=$sched['duration'];
                                    $total_member_course_duration +=$sched['duration'];
                            }

                        }elseif($contains==false){

                        }

                    }else{

                    }

            }
        }

         $total_member_course_duration;

        if(count($final_schedual)<=0)
        {
            return back()->withErrors('somting went wrong you must select at least one day from Schedule ')->withInput();
        }
        // return $total_old_member_course_duration;
         $total_member_course_hours = ( ($total_member_course_duration+$total_old_member_course_duration) /60) ;

        // validation for total_member_course_hours

        $parent_member_courses = $parent->member_course()->where('status',1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach($parent_member_courses as $parent_member_course)
        {
            if($parent_member_course->id != $member_course->id){
            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
            }
        }
        // return $total_used_hours_of_parent_member_courses;
         $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses ;
        if(($total_member_course_hours > $total_unused_hours_of_parent_member_courses))
        {

            // validation false

            // return 'here';
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        $total_member_course_price = $parent_hour_rate * $total_member_course_hours ;
        $inputs = $request->only(['duration','teacher_id','course_id']);
        foreach($final_schedual as $schedual_item){
             $schedual_item;
        $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
        $date =  date("Y-m-d", strtotime($schedual_item['date']));
        $time =  date("H:i", strtotime($schedual_item['time']));
        $date_time= date('Y-m-d H:i:s', strtotime("$date $time"));
        $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
        $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
        $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
        $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date,  'UTC');
        $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
        $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
        // check teacher doesn't have any active trial same time
         $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
            ->where('family_member_id','!=',$student_id)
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
            ->where('course_id','!=',$request['course_id'])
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
        foreach($member_course->member_course_details as $member_course_detail){
            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
            $member_course_detail_date = Carbon::parse($member_course_detail_date);
            if($member_course_detail_date->lessThanOrEqualTo($today)){
                // return 'here 1';
            }else{
                $member_course_detail->forceDelete();
            }

        }

        foreach($final_schedual as $item)
        {
            MemberCourseDetails ::create(
                ['member_course_id'=>$member_course->id,
                'day'=>$item['name'],
                'date'=>$item['date'],
                'time'=>$item['time'],
                'duration'=>$item['duration'],
                'status'=>'1',
                'type'=>'1']
            );
        }

        session()->flash('success', __('dashboard.updated'));
        return redirect()->route('management.members.show', $id);
    }


    public function destroy($id ,$student_id , $member_course_id)
    {
        $member_course = MemberCourse::find($member_course_id);
        foreach($member_course->member_course_details as $member_course_detail){
            $member_course_detail->delete();
        }
        $member_course->delete();
        // if (is_null($student->deleted_at)) {
        //     $student->delete();

        //     session()->flash('success', "Deleted successfully");
        // } else {
        //     $student->forceDelete();
        //     session()->flash('success', "Force delete successfully");
        // }
        session()->flash('success', "Deleted successfully");
        return back();
    }
}
