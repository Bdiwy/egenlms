<?php

namespace App\Http\Controllers\Management;

// use DateTime;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\NewRequest;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
// use Illuminate\Support\Facades\Date;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class NewRequestController extends Controller
{
    private $resources = 'new_requests';

    private $resource = [
        'route' => 'management.new-requests',
        'view' => "new_requests",
        'icon' => "user-secret",
        'title' => "New Request",
        'action' => "",
        'header' => "New Request"
    ];

    public function index()
    {
        $new_requests = NewRequest::all();
        $data = $new_requests;
        $resource = $this->resource;
        $titleOfTable =  $this->resource['title'];
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));

        // return view('management.views.salaries.index');
    }

    public function create()
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create New Request';

        return view('management.views.' . $this->resource['view'] . '.create', compact( 'resource', 'countries', ));
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = NewRequest::findOrFail($id);
        // $countries = DB::table('countries')->select('id','name')->get();
        // $currency = Currency::orderBy('id')->get();
        $date = NewRequest::count();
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

        $item = NewRequest::findOrFail($id);
        $inputs = $request->all();
        $item->update($inputs);

        session()->flash('success', __('teacher.salary.updated'));
        return redirect()->route($this->resource['route'].'.index');

        // return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'resource','date',));
    }


    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email|unique:new_requests|unique:students|unique:admins|unique:teachers',
            'phone' => 'required|unique:students',
            'country' => 'required',
            'course_name' => 'required',


        ]);
        $inputs = $request->except('timezone_diff');
        $newUser = NewRequest::create($inputs);
        session()->flash('success', 'New Request added');
        return redirect()->route($this->resource['route'] . '.index');
    }



    public function destroy($id)
    {

        $teacher_salary = NewRequest::find($id);
        $teacher_salary->delete();
        session()->flash('success', "Deleted successfully");

        return back();


    }

}
