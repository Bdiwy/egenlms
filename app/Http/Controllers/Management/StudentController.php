<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Country;
use App\Models\Currency;
use App\Models\FamilyMembers;
use App\Models\FamilyOwnerStatus;
use App\Models\passwordsUpdate;
use App\Models\Payment_mode;
use App\Models\State;
use App\Models\Student;
use App\Models\Timezone;
use App\Models\Trial;
use Carbon\Carbon;
use Carbon\CarbonTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use Validator;

class StudentController extends Controller
{

    private $resources = 'students';

    private $resource = [
        'route' => 'management.families',
        'view' => "students",
        'icon' => "user-secret",
        'title' => "Students",
        'action' => "",
        'header' => "Families"
    ];

    public function index()
    {
        $data['Active'] = Student::where('status', 'Active')->orderBy('id')->paginate(50);
        $resource = $this->resource;
        $titleOfTable =  "Active Families";
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function oneScope($id)
    {
        if ($id == 'SoftDelete') {
            $data['Active'] = Student::onlyTrashed()->orderBy('id')->paginate(50);
            $titleOfTable = "Deleted Families";
        } else {
            $titleOfTable = $id . " Families";
            $data['Active'] = Student::where('status', $id)->orderBy('id')->paginate(50);
        }
        $resource = $this->resource;

        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function create()
    {
        $countries = DB::table('countries')->select('id','name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create Family';
        $status = FamilyOwnerStatus::all();
        $payment_mode = Payment_mode::select('code','name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.'.$this->resources.'.create',compact('currency','payment_mode','resource','countries','status'));
    }

    public function getCityTimezone (Request $request)
    {
        $state = State::where('country_id',$request->id)->get();
        $timezone = Timezone::where('country_id',$request->id)->get();
        $newState = '';
        $newZone = '<option disabled selected>Choose timezone</option>';

        foreach ($state as $on) {
            $newState.= "<option value='".$on->id."'>".$on->name."</option>";
        }

        foreach ($timezone as $zon) {
            $newTz = new CarbonTimeZone($zon->name);
            $selectTz = $newTz->toOffsetName();
            $newZone.= "<option value='".$zon->name."'>".$zon->name .' ('.$selectTz.")</option>";
        }


        return response()->json([
            "status"    => '1',
            "msg"       => [$newState,$newZone]
        ]);

    }

    public function getTimeDifference (Request $request)
    {
//        $tz = Timezone::where('id',$request->id)->first();
        $newTz = new CarbonTimeZone($request->id);
        $selectTz = $newTz->toOffsetName();

        $adminTz = Auth::guard('admin')->user()->timeZone;

        if (strpos($selectTz,'-')){
            $selectTz = str_replace([':', '00'],' ',$selectTz);
            return abs($selectTz)*-1+($adminTz*-1);
        } else {
            $selectTz = str_replace([':', '00'],' ',$selectTz);
            return (int)$selectTz+($adminTz*-1);
        }

    }

    public function store(Request $request)
    {

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required|unique:students',
            'email' => 'required|email|unique:admins|unique:teachers',
            'password' => 'min:6',
            'phone' => 'required',
            'city' => 'required',
            'country' => 'required',
            'timezone' => 'required',
            'status' => 'required',
        ]);

        $inputs = $request->except('timezone_diff');

        $inputs['image'] = "https://ui-avatars.com/api/?name=".$request->first_name."+".$request->last_name."&background=random&rounded=true&bold=true&uppercase=true";


        $newTz = new CarbonTimeZone($request->timezone);
        $selectTz = $newTz->toOffsetName();

        $inputs['timezone_diff'] =$selectTz;

        $newUser = Student::create($inputs);


        passwordsUpdate::updateOrCreate(
            ['user_id'     => $newUser->id],
            ['password'          => $inputs['password']]);

        session()->flash('success', 'New Family added');
        return redirect()->route($this->resource['route'].'.index');
    }

    public function show($id)
    {
        $UserData = Student::with('familyMembers')->where('id',$id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('code', 'name')->get(); 
        $resource['action'] = 'Show';
//        $children = FamilyMembers::where('parent_id', $id)->get();
        $data = $UserData;
//        $data['Children'] = $children;
       /* if(count($children) > 0){
            $childrenIds = $children->pluck('id');
            $familyTrials = Trial::whereIn('student_id', $childrenIds)->get();
            $tz = $UserData['timeZone'];
            if(count($familyTrials) > 0){
                foreach ($familyTrials as $trial){
                    $date = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
                    if(str_contains($tz,"+")){
                        $trial['Date_Time'] = $date->addHours(ltrim($tz,$tz[0]))->format('Y-m-d H:i');
                    }else{
                        $trial['Date_Time'] = $date->subHours(ltrim($tz,$tz[0]))->format('Y-m-d H:i');

                    }

                    $end_date_time = $date->addMinutes($trial['duration']);
                    $trial['End_Date'] = $end_date_time;
                }
                $data['Trials'] = $familyTrials;
            }
        }*/
        return view('management.views.'.$this->resources.'.show',compact('data', 'resource', 'payment_mode'));

    }

    public function edit($id)
    {
        $countries = DB::table('countries')->select('id','name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = Student::findOrFail($id);
        $status = FamilyOwnerStatus::all();
//        $date = Admin::count();
//        $students = Student::where('id', '!=', $id)->select('id', 'first_name', 'last_name')->get();
        $payment_mode = Payment_mode::select('code','name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.' .$this->resources. '.edit', compact('status','item','currency','payment_mode','countries', 'resource'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required|unique:students,user_name,'.$id,
            'email' => 'required|email|unique:teachers,email,'.$id,
            'password' => 'nullable|min:6',
            'phone' => 'required',
            'city' => 'required',
            'country' => 'required',
            'timezone' => 'required',
            'status' => 'required',
        ]);

        $item = Student::find($id);
        $inputs = $request->all();

        if ($request->has('password') && !empty($request->password)) {
            passwordsUpdate::updateOrCreate(
                ['user_id'     => $id],
                ['password'          => $inputs['password']]);
        }
        $item->update($inputs);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'].'.show',$id);
    }

    public function add_missing_data (Request $request, $id)
    {
        $request->validate([
            "age"   => 'nullable|numeric',
            "alt_phone" => 'nullable|numeric',
            "gender"    => 'nullable|string',
            "hour_rate" => 'nullable|numeric',
            "total_hour"    => 'nullable|numeric',
            "payment_method"    => 'nullable|numeric',
        ]);

        $item = Student::find($id);
        $inputs = $request->all();


        $item->update($inputs);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'].'.show',$id);
    }

    public function restore($id)
    {
        $student = Student::withTrashed()->find($id)->restore();
        session()->flash('success', __('dashboard.restore'));
        return back();
    }

    public function destroy($id)
    {
        $student = Student::withTrashed()->find($id);

        if (is_null($student->deleted_at)) {
            $student->delete();
            $familyMembers = FamilyMembers::where('parent_id',$id)->get();
            foreach ($familyMembers as $Member){
                $Member->delete();
            }
            session()->flash('success', "Deleted successfully");
        } else {
            $student->forceDelete();
            session()->flash('success', "Force delete successfully");
        }
        return back();
    }
}
