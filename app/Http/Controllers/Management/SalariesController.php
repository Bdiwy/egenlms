<?php

namespace App\Http\Controllers\Management;

// use DateTime;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\TeacherSalary;
use App\Models\passwordsUpdate;
use App\Models\TeacherSalaryClass;
use App\Models\MemberCourseDetails;
// use Illuminate\Support\Facades\Date;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SalariesController extends Controller
{
    private $resources = 'salaries';

    private $resource = [
        'route' => 'management.salaries',
        'view' => "salaries",
        'icon' => "user-secret",
        'title' => "Teachers Salaries",
        'action' => "",
        'header' => "salaries"
    ];

    public function index()
    {
        $teacher_salaries = TeacherSalary::all();
        $data = $teacher_salaries;
        $resource = $this->resource;
        $titleOfTable =  $this->resource['title'];
        $teachers = Teacher::where('status', 'Active')->get();
        return view('management.views.' . $this->resource['view'] . '.index', compact('teachers','data', 'titleOfTable', 'resource'));

        // return view('management.views.salaries.index');
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = TeacherSalary::findOrFail($id);
        // $countries = DB::table('countries')->select('id','name')->get();
        // $currency = Currency::orderBy('id')->get();
        $date = TeacherSalary::count();
        return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'resource','date',));
    }


    public function update(Request $request,$id)
    {

        $rules =  [
            'fine' => 'required',
            'fixed' => 'required',
            'gift' => 'required',
            'status' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()) {
            session()->flash('danger',$validator->errors()->all()[0]);
            return back();
        }

        $item = TeacherSalary::findOrFail($id);
        $inputs = $request->all();
        $item->update($inputs);

        session()->flash('success', __('teacher.salary.updated'));
        return redirect()->route($this->resource['route'].'.index');

        // return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'resource','date',));
    }


    public function store(Request $request){
        // return $request;

        $request->validate([
            'month'             => 'required',
            'date_range'        => ['required', function ($attribute, $value, $fail) {
                    if (!str_contains($value, 'to')) {
                        $fail("The $attribute must contain the word 'to'.");
                    }
                }
            ],
            'generatestaff'     => 'nullable|numeric',
            'generateteacher'   => 'nullable|numeric',
            'teachers'          => 'array|min:1',
        ], [
            "date_range.*" => "Date must be a range",
        ]);

        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates= count($array_of_dates);
        if($count_of_array_of_dates == 1){
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = $from_date ;
        }else{
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = explode(' to ', $request->date_range)[1];
        }
         $dateFrom = \Carbon\Carbon::createFromFormat('Y-m-d',$from_date);
        $dateTo =\Carbon\Carbon::createFromFormat('Y-m-d',$to_date);
        $diffInDays = $dateFrom->diffInDays($dateTo);
        if($diffInDays<=28){
            session()->flash('danger','the selected date range must be in a month range');
            return back();
        }
        $teacher_salaries = TeacherSalary::whereIn('teacher_id', $request->teachers)->where('month', $request->month)->count();
        if($teacher_salaries != 0){
            // return 'count is not equal zero';
            session()->flash('danger', 'Salary of month to this teacher generated before');
            return back();
        }
        $courses_ids = [];
        $all_teachers =Teacher::whereIn('id',$request->teachers)->get();
        foreach($all_teachers as $teacher){
            $all_teacher_classes = $teacher->member_course_datails()
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->where(function ($query) {
                $query->where([['status','=' ,4]])
                    ->orWhere([['status','=' ,3]])
                    ->orWhere([['status','=' ,8]]);
            })->get();
            $total_amount = 0;
            $classes_number = 0;
            $trials_number = 0;
            $total_hours_number = 0;
            $student_absent_hours = 0;
            $teacher_absent_hours = 0;
            $attended_hours = 0;
            foreach($all_teacher_classes as $all_classes  ){

                if($all_classes->type==1){

                    // for courses classes
                    $classes_number +=1;
                    if($all_classes->status == 4 && $all_classes->accounting_statement!=3 ){

                        $student_absent_hours +=$all_classes->duration;
                    }elseif($all_classes->status == 8 && $all_classes->accounting_statement!=3 ){

                        $attended_hours +=$all_classes->duration;
                    }elseif($all_classes->status == 3 && $all_classes->accounting_statement!=3 ){
                        // $classes_number -=1;
                        $teacher_absent_hours +=$all_classes->duration;
                    }

                }elseif($all_classes->type==2){
                    // for trials
                    $trials_number +=1;
                    if($all_classes->status == 4 && $all_classes->accounting_statement!=3 ){

                        $student_absent_hours +=$all_classes->duration;
                    }elseif($all_classes->status == 8 && $all_classes->accounting_statement!=3 ){
                        // $trials_number +=1;
                        $attended_hours +=$all_classes->duration;
                    }elseif($all_classes->status == 3 && $all_classes->accounting_statement!=3 ){
                        // $trials_number -=1;
                        $teacher_absent_hours +=$all_classes->duration;
                    }

                }else{

                }


            }

            $student_absent_hours = $student_absent_hours/60;
            $teacher_absent_hours = $teacher_absent_hours/60;
            $attended_hours = $attended_hours/60;
            $total_hours_number = ($student_absent_hours +  $attended_hours)-$teacher_absent_hours;
            $total_amount = $total_hours_number * $teacher->hour_rate;
            if($teacher->fixed_salay){
                $fixed_salay = $teacher->fixed_salay;
            }else{
                $fixed_salay = 0;
            }
            $data = array(
                'total_amount'=>$total_amount,
                'fixed'=>$fixed_salay,
                'fine'=>0,
                'gift'=>0,
                'total_hours'=>$total_hours_number,
                'student_absent_hours'=>$student_absent_hours,
                'teacher_absent_hours'=>$teacher_absent_hours,
                'attended_hours'=>$attended_hours,
                'cash_number'=>$teacher->alt_phone,
                'classes_number'=>$classes_number,
                'trials_number'=>$trials_number,
                'teacher_id'=>$teacher->id,
                'status'=>0,
                'month'=>$request->month,
                'from_date'=>$from_date,
                'to_date'=>$to_date,
            );



            $teacher_salary = TeacherSalary::create($data);
            // $teacher_salary_classes =TeacherSalaryClass::create($classes_data);

            session()->flash('success', 'Salary Generated Successfully');
            return redirect()->back();
        }
        //  $all_courses_classes = MemberCourseDetails::

        
    }



    public function destroy($id)
    {

        $teacher_salary = TeacherSalary::find($id);
        $teacher_salary->delete();
        session()->flash('success', "Deleted successfully");

        return back();


    }

}
