<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Conflicts;
use App\Models\Country;
use App\Models\GroupSessions;
use App\Models\MemberCourseDetails;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timezone;
use App\Models\Timezone as ModelsTimezone;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TimezoneController extends Controller
{
    private $resources = 'Timezone';

    private $resource = [
        'route' => 'management.timezones',
        'view' => "Timezone",
        'icon' => "user-secret",
        'title' => "TIMEZONES",
        'action' => "",
        'header' => "Timezones"
    ];

    public function index()
    {
        $data = ModelsTimezone::with('Country')->orderBy('id', 'DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable = "Timezones";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'name' => 'required',
        ]);

        $Country = ModelsTimezone::create($request->all());
        session()->flash('success', 'Store Timezone Successfully');
        return redirect()->route($this->resource['route'] . '.index');

    }

    public function create()
    {
        $counys = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create Tiemzone';
        return view('management.views.' . $this->resource['view'] . '.create', compact('counys', 'resource'));
    }

    public function edit($id)
    {
        $counys = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit Tiemzone';
        $item = ModelsTimezone::findOrFail($id);
        return view('management.views.' . $this->resource['view'] . '.edit', compact('counys', 'resource', 'item'));
    }

    public function destroy($id)
    {
        $Timezone = ModelsTimezone::findOrfail($id);
        $Timezone->delete();
        session()->flash('success', 'Delete Timezone Successfully');
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function show()
    {
        $countries = Student::distinct()->orderBy('country', 'DESC')->pluck('country');

        return view('management.views.timezone_updater.index', compact('countries'));
    }
    public function showConvert()
    {
        $countries = Student::distinct()->orderBy('country', 'DESC')->pluck('country');

        return view('management.views.timezone_updater.index_convert', compact('countries'));
    }
    public function updateCountryTimezone(Request $request)
    {
        $system_tz = system_tz();
        $country = $request->country;
        $timezone = Timezone::where('country_id', $country)->first()->name;
        $transition_data = $this->getNextTransitionDate($timezone);

        if (abs($this->getCurrentTimeInTimezone($timezone)->diffInDays($transition_data)) > 7) {
            session()->flash('danger', "You Can't Update This Country. Time Interval Exceeded. Max 7 Days");
            return redirect()->back();
        }

        if (is_bool($transition_data)) {
            session()->flash('danger', "Invalid Country. No Transition Date Found.");
            return redirect()->back();
        }

        $sessions = MemberCourseDetails::whereDate('student_date', '>=', $transition_data->format('Y-m-d'))
            ->whereHas('parent', function ($query) use ($country) {
                $query->where('country', $country);
            })
            ->get();

        $sessions = $sessions->merge(GroupSessions::with(['member_course_session' => function ($query) {
            $query->select('id', 'teacher_id');
        }])->whereDate('student_date', '>=', $transition_data->format('Y-m-d'))->get());

        foreach ($sessions as $session) {
            $conflict = Conflicts::where('existing_member_course_id', $session->member_course_id)->orWhere('conflicting_member_course_id', $session->member_course_id)->first();
            if (!$conflict || $conflict->status == 0) {
                $teacher_date = $session->teacher_date;
                $teacher_time = $session->teacher_time;
                $admin_date = $session->admin_date;
                $admin_time = $session->admin_time;

                $teacher_tz = teacher_tz($session->teacher_id);

                $new_teacher_dateTime = Carbon::parse("$teacher_date $teacher_time", $teacher_tz);
                $new_admin_dateTime = Carbon::parse("$admin_date $admin_time", $system_tz);

                if ($this->isDaylightSavingTime($timezone)) {
                    $new_teacher_dateTime->addHour();
                    $new_admin_dateTime->addHour();
                } else {
                    $new_teacher_dateTime->subHour();
                    $new_admin_dateTime->subHour();
                }
                $session->update([
                    "teacher_time" => $new_teacher_dateTime->format('H:i'),
                    "teacher_date" => $new_teacher_dateTime->format('Y-m-d'),
                    "admin_time" => $new_admin_dateTime->format('H:i'),
                    "admin_date" => $new_admin_dateTime->format('Y-m-d'),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Country Timezones Updated Successfully');
    }

    private
    function getNextTransitionDate($timezone)
    {
        // Get the current date
        $currentDate = Carbon::now($timezone);

        // Get the transition dates
        $transitions = timezone_transitions_get(timezone_open($timezone));

        // Filter out the transitions that are in the future and are DST changes
        $futureTransitions = array_filter($transitions, function ($transition) use ($currentDate) {
            return $transition['ts'] > $currentDate->timestamp && $transition['isdst'];
        });

        // Sort the future transitions by timestamp
        usort($futureTransitions, function ($a, $b) {
            return $a['ts'] - $b['ts'];
        });

        // Get the next transition date
        $nextTransition = reset($futureTransitions);

        // Output the next transition date
        if ($nextTransition) {
            return Carbon::createFromTimestamp($nextTransition['ts'], $timezone)->startOfDay();
        }

        return false;
    }

    private
    function getCurrentTimeInTimezone($timezone)
    {
        $local = Carbon::now($timezone);
        $local_offset = $local->getOffset() / 3600;
        $local->addHours($local_offset);
        return $local;
    }

    private
    function isDaylightSavingTime($timezone)
    {
        $currentDate = $this->getCurrentTimeInTimezone($timezone);

        // Get the transition dates for daylight saving time
        $transitions = array_chunk(timezone_transitions_get(timezone_open($timezone)), 2);

        foreach ($transitions as $transition) {
            // Check if the current date is between the start and end of daylight saving time
            if (count($transition) == 2 && isset($transition[0]['ts'], $transition[1]['ts'])) {
                // Check if the timestamps are valid
                if ($transition[0]['ts'] > 0 && $transition[1]['ts'] > 0) {
                    // Create Carbon instances from valid timestamps
                    $startTransition = Carbon::createFromTimestamp($transition[1]['ts']);
                    $endTransition = Carbon::createFromTimestamp($transition[0]['ts']);

                    // Check if the current date is between the start and end of daylight saving time
                    if ($currentDate->between($startTransition, $endTransition)) {
                        return true; // It's daylight saving time
                    }
                }
            }
        }
        return false; // It's standard time
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'name' => 'required',
        ]);

        $Timezone = ModelsTimezone::findOrfail($id);
        $Timezone->update($request->all());
        session()->flash('success', 'Update Timezone Successfully');
        return redirect()->route($this->resource['route'] . '.index');

    }

    public
    function transitionDateWithExample(Request $request)
    {
//        return $request;
        $timezone = Timezone::where('country_id', $request->id)->first()->name;
        $transition_date = $this->getNextTransitionDate($timezone);
        if ($transition_date == false) {
            $time_change = '<span class="badge bg-label-danger">None</span>';
        } else if ($this->isDaylightSavingTime($timezone)) {
            $time_change = '<span class="badge bg-label-primary">06:00</span>
                                <i class="bx bxs-chevron-right mt-1 ms-1 me-1"></i>
                                <span
                                    class="badge bg-label-primary">07:00</span>';
        } else {
            $time_change = '<span class="badge bg-label-primary">06:00</span>
                                <i class="bx bxs-chevron-right mt-1 ms-1 me-1"></i>
                                <span
                                    class="badge bg-label-primary">05:00</span>';
        }

        return response()->json([
            'transition_date' => $transition_date ? $transition_date->format('Y-m-d') : 'None',
            'time_change' => $time_change,
        ]);
    }
}
