<?php

namespace App\Http\Controllers\Management;

// use DateTime;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\StaffSalary;

// use Illuminate\Support\Facades\Date;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class StaffSalariesController extends Controller
{
    private $resources = 'staff-salaries';

    private $resource = [
        'route' => 'management.staff-salaries',
        'view' => "staff-salaries",
        'icon' => "user-secret",
        'title' => "Staff Salaries",
        'action' => "",
        'header' => "staff-salaries"
    ];

    public function index()
    {
        $teacher_salaries = StaffSalary::orderBy('id')->paginate(150);
        $data = $teacher_salaries;
        $resource = $this->resource;
        $titleOfTable = $this->resource['title'];
        $staff = User::where('status', 'Active')->get();
        $months = StaffSalary::distinct()
            ->pluck('month');
        return view('management.views.' . $this->resource['view'] . '.index', compact('months', 'staff', 'data', 'titleOfTable', 'resource'));

        // return view('management.views.salaries.index');
    }

    public function onescope($id)
    {
        $teacher_salaries = StaffSalary::where('month', $id)->get();
        $data = $teacher_salaries;
        $resource = $this->resource;
        $titleOfTable = $this->resource['title'];
        $staff = User::where('status', 'Active')->get();
        $months = StaffSalary::distinct()
            ->pluck('month');
        return view('management.views.' . $this->resource['view'] . '.index', compact('id', 'months', 'staff', 'data', 'titleOfTable', 'resource'));
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = StaffSalary::findOrFail($id);
        // $countries = DB::table('countries')->select('id','name')->get();
        // $currency = Currency::orderBy('id')->get();
        $date = StaffSalary::count();
        return view('management.views.' . $this->resource['view'] . '.edit', compact('item', 'resource', 'date',));
    }


    public function update(Request $request, $id)
    {

        $rules = [
            'fine' => 'required',
            'gift' => 'required',
            'status' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }

        $item = StaffSalary::findOrFail($id);
        $inputs = $request->all();
//        $inputs['total_amount'] = $item->total_amount - $item->gift + $request->gift + $item->fine - $request->fine;
        $item->update($inputs);

        session()->flash('success', "Salary Updated Successfully");
        return redirect()->route($this->resource['route'] . '.index');

        // return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'resource','date',));
    }


    public function store(Request $request)
    {
        // return $request;

        $request->validate([
            'month' => 'required',
            'date_range' => [
                'required', function ($attribute, $value, $fail) {
                    if (!str_contains($value, 'to')) {
                        $fail("The $attribute must contain the word 'to'.");
                    }
                }
            ],
            'generatestaff' => 'nullable|numeric',
            'staff_members' => 'nullable|array|min:1',
        ], [
            "date_range.*" => "Date must be a range",
        ]);

        if ($request->has('generatestaff') and $request->generatestaff == 1) {
            $request->validate([
                'generatestaff' => 'required|numeric',
                'staff_members' => 'required|array|min:1',
            ]);

            $array_of_dates = explode(' to ', $request->date_range);
            $from_date = $array_of_dates[0];
            $to_date = $array_of_dates[1];

            $all_staff_members = User::whereIn('id', $request->staff_members)->get();
            foreach ($all_staff_members as $staff_member) {
                $staff_member_stalaries = StaffSalary::select("user_id")->where([['user_id', $staff_member->id], ['month', $request->month]]);
                if ($staff_member_stalaries->count() != 0) {
                    foreach ($staff_member_stalaries->get() as $value) {
                        session()->flash('danger', "Salary of month to <b>'" . staff_name($value->user_id) . "'</b> generated before");
                    }
                } else {
                    $data = array(
                        'total_amount' => $staff_member->salary ?? 0,
                        'fine' => 0,
                        'gift' => 0,
                        'cash_number' => $staff_member->phone,
                        'user_id' => $staff_member->id,
                        'status' => 0,
                        'month' => $request->month,
                        'from_date' => $from_date,
                        'to_date' => $to_date,
                    );
                    StaffSalary::create($data);
                }
            }
            session()->flash('success', 'Salary Generated Successfully');
            return redirect()->back();
            //  $all_courses_classes = MemberCourseDetails::
        }
        else{
                session()->flash('danger', 'Salary Not Generated ');
                return redirect()->back();
            }

    }


    public function destroy($id)
    {

        $staff_member_salary = StaffSalary::find($id);
        $staff_member_salary->delete();
        session()->flash('success', "Deleted successfully");

        return back();
    }
}
