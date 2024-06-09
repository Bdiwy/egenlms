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
use Symfony\Contracts\Service\Attribute\Required;

class NewRequestController extends Controller
{
    private $resources = 'new_requests';
    private $statVariable;

    private $resource = [
        'route' => 'management.new-requests',
        'view' => "new_requests",
        'icon' => "user-secret",
        'title' => "New Request",
        'action' => "",
        'header' => "New Request"
    ];

    public function __construct(Request $request)
    {
        if ($request->date_range) {
            $array_of_dates = explode(' to ', $request->date_range);
            $count_of_array_of_dates = count($array_of_dates);
            if ($count_of_array_of_dates == 1) {
                $from_date = explode(' to ', $request->date_range)[0];
                $to_date = $from_date;
            } else {
                $from_date = explode(' to ', $request->date_range)[0];
                $to_date = explode(' to ', $request->date_range)[1];
            }
        } else {
            $from_date = null;
            $to_date = null;
        }


        $this->statVariable = [
            // regular classes
            'totalRequests'      => NewRequest::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })
                // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                //     return $query->WhereDate('created_at', $today);
                // })
                ->count(),
            'pendingRequests'    => NewRequest::whereIn('status', ['0'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })
                // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                //     return $query->WhereDate('created_at', $today);
                // })
                ->count(),
            'onTrialRequests'    => NewRequest::whereIn('status', ['1'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })
                // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                //     return $query->WhereDate('created_at', $today);
                // })
                ->count(),
            'paidRequests'     => NewRequest::whereIn('status', ['2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })

                // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                //     return $query->WhereDate('created_at', $today);
                // })
                ->count(),
            'unpaidRequests'     => NewRequest::whereIn('status', ['3'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })

                // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                //     return $query->WhereDate('created_at', $today);
                // })
                ->count(),

            'archiveRequests'     => NewRequest::whereIn('status', ['4'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })

                // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                //     return $query->WhereDate('created_at', $today);
                // })
                ->count(),



        ];
        // $this->statVariable['currentHour'] = $this->statVariable['currentHour'] / 60 ;
        // dd($today);
        // dd($this->stathomePage['classQueue']);
    }

    public function index(Request $request)
    {
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = $from_date;
        } else {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = explode(' to ', $request->date_range)[1];
        }

        $stat = $this->statVariable;
        $new_requests = NewRequest::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('created_at', [$from_date, $to_date]);
            })

            ->get();
        $data = $new_requests;
        $resource = $this->resource;
        $titleOfTable =  $this->resource['title'];
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'stat', 'titleOfTable', 'resource'));

        // return view('management.views.salaries.index');
    }

    public function create()
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create New Request';

        return view('management.views.' . $this->resource['view'] . '.create', compact('resource', 'countries',));
    }


    public function changeStatus(Request $request, $id)
    {
        $new_request = NewRequest::findOrfail($id);
        $new_request->update(['status' => $request->status]);
        session()->flash('success', 'Update New Request Status Successfully');
        return redirect()->back();
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = NewRequest::findOrFail($id);
        // $countries = DB::table('countries')->select('id','name')->get();
        // $currency = Currency::orderBy('id')->get();
        $date = NewRequest::count();
        return view('management.views.' . $this->resource['view'] . '.edit', compact('item', 'resource', 'date',));
    }


    public function update(Request $request, $id)
    {

        $rules =  [
            'fine' => 'required',
            'fixed' => 'required',
            'gift' => 'required',
            'status' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }

        $item = NewRequest::findOrFail($id);
        $inputs = $request->all();
        $item->update($inputs);

        session()->flash('success', __('teacher.salary.updated'));
        return redirect()->route($this->resource['route'] . '.index');

        // return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'resource','date',));
    }


    public function store(Request $request)
    {

        // Output the subdomain
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email|unique:new_requests|unique:students|unique:users|unique:teachers',
            'phone' => 'required|unique:students',
            'country' => 'required',
            'course_name' => 'required',
        ]);
        $inputs = $request->except('timezone_diff');
        $newUser = NewRequest::create($inputs);
        session()->flash('success', 'New Request added');
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function storeFromWordPress(Request $request)
    {
        // return $request;
        // $url = $request->url();
        $url = "https://system.qurantalent.com/store-wordpress";
        $parsedUrl = parse_url($url);
        // Get the host
        $host = $parsedUrl['host'];
        // Split the host by dots
        $parts = explode('.', $host);
        // Extract the subdomain
        $subdomain = $parts[count($parts) - 2] . '.' . $parts[count($parts) - 1];
        // return $subdomain;
        // Validate the incoming data
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string',
            'phone' => 'required',
            'email' => 'required|email',
            'last_name' => 'nullable',
            'country' => 'nullable',
            'age' => 'nullable',
            'gender' => 'nullable',
            'status' => 'nullable',
            'trial_date' => 'nullable',
            'trial_time' => 'nullable',
            'teacher' => 'nullable',
            'course_name' => 'nullable',
            'note' => 'nullable',
            'timezone'=> 'nullable',
            'children'=> 'nullable',
            'hear_from'=> 'nullable',
            'coupone_code'=> 'nullable',
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            // return redirect()->route('try-again');
            $data = array('status'=>0,'errors' => $validator->errors());
            return response()->json($data, 422);
            // return response()->json([
            //     'status' => 0,
            //     'message' => "Failds is requ"
            // ]);
        }
        // If validation passes, create the record
        $newRequest = NewRequest::create($request->only([
            'first_name', 'last_name', 'phone', 'country', 'email', 'gender', 'age', 'status',
            'trial_date', 'trial_time', 'teacher', 'course_name', 'note','timezone','children','hear_from','coupone_code'
        ]));
        // Return success response
        if ($newRequest) {
            return response()->json([
                'status' => 1,
                'message' => "store successfully"
            ]);
        } else {
            return response()->json([
                'status' => 1,
                'message' => "Error in data, Please try again"
            ]);
        }
        // return redirect()->url($subdomain.'/thank-you');
    }
    public function destroy($id)
    {
        $teacher_salary = NewRequest::find($id);
        $teacher_salary->delete();
        session()->flash('success', "Deleted successfully");
        return back();
    }
}
