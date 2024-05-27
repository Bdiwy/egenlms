<?php

namespace App\Http\Controllers\Management;

use App\Models\City;
use App\Models\MemberCourseDetails;
use App\Models\State;
use App\Models\Country;
use App\Models\Setting;
use App\Models\Timezone;
use App\Models\SystemNotify;
use App\Models\WhatsappReviews;
use Illuminate\Http\Request;
use App\Models\EmailsContainer;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    private $resources = 'Settings';
    private $resource = [
        'route' => 'management.system-information',
        'view' => "settings",
        'header' => "System settings"
    ];
    public function index()
    {
    }
    public function runBackup()
    {
        // Run the database:backup command
        \Artisan::call('database:backup');
        return response()->back()->with('session','download is successful');
    }
    public function whatsapp()
    {
        return view('management.views.' . $this->resource['view'] . '.whatsapp');
    }
    public function emails()
    {
        $data = EmailsContainer::orderBy('id')->get();
        return view('management.views.' . $this->resource['view'] . '.emails', compact('data'));
    }
    public function emailsAdd(Request $request)
    {
        $request->validate([
            'server' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
            'port' => 'required|numeric',

        ]);
        $inputs = $request->all();

        EmailsContainer::create($inputs);
        session()->flash('success', 'Store Email Successfully');
        return redirect()->back();
    }
    public function emailsDestroy($id)
    {
        $state = EmailsContainer::findOrfail($id);
        $state->delete();
        session()->flash('success', 'Delete email successfully');
        return redirect()->back();
    }
    public function backup()
    {
        $resource = $this->resource;
        $item = Setting::first();

        return view('management.views.' . $this->resource['view'] . '.backup', compact(
            'resource',
            'item',
        ));
    }
    public function SocilaMedia()
    {
        $resource = $this->resource;
        $item = Setting::first();
        return view('management.views.' . $this->resource['view'] . '.socialmedia', compact(
            'resource',
            'item',
        ));
    }
    public function notification()
    {
        $data = SystemNotify::first();
        return view('management.views.' . $this->resource['view'] . '.notification', compact('data'));
    }
    public function notificationupdate(Request $request)
    {
        ////////////////////////////
        $item = SystemNotify::find($request->id);

        $inputs = $request->only(["appnotifiy", "invoice","invoicereminder", "class_updates", "classreminder", 'classreminderteacher', "courseupdates_student", "course_updates", "family_status", "salaries",]);


        $item->update($inputs);
        session()->flash('success', 'Update Successfully');
        return redirect()->back();
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $resource = $this->resource;

        $item = Setting::first();
        $countries = Country::select('name', 'id')->get();
        $timezones = Timezone::all();

        return view('management.views.settings.index', compact(
            'resource',
            'item',
            'countries',
            'timezones'
        ));
    }

    public function update(Request $request, $id)
    {
        // return $request;
        $bank = Setting::findOrfail($id);
        $innputs = $request->all();
        if ($request->has('city')) {
            $innputs['city'] = State::select('name')->find($request->city)->name;
        }
        if ($request->has('country')) {
            $innputs['country'] = Country::select('name')->find($request->country)->name;
        }
        if ($request->has('logo')) {
            $filename = $this->uploadFile($request->logo, 'uploads');
            $innputs['logo'] = $filename;
        }
        if ($request->has('domain')) {
            $innputs['domain'] = $request->domain;
        }
        if ($this->isWhatsappAvailable()) {
            if ($request->group_name != $bank->group_name) {
                if (!is_null($innputs['group_name'])) {
                    $groupID = $this->getGroupId($innputs['group_name']);
                    if (is_null($groupID)) {
                        return back()->with('danger', 'Connected Whatsapp Number Is Not In The Provided Group Name')->withInput();
                    }
                    $innputs['group_id'] = $groupID;
                    $innputs['group_name'] = $request->group_name;
                } else {
                    $innputs['group_id'] = 'default';
                    $innputs['group_name'] = 'default';
                }
            }
        } else {
            $review_inputs = [
                "user_id" => $bank->id,
                "user_type" => 3,
            ];
            WhatsappReviews::updateOrCreate($review_inputs, $review_inputs);
        }

        $this->updateTimezone($id, $request->country, $request->city, $request->timezone, null, 'admin');
        $bank->update($innputs);
        session()->flash('success', 'Update Successfully');
        return redirect()->back();
    }
    public function save_privacy(Request $request, $id)
    {
        $bank = Setting::findOrfail($id);
        $bank->update($request->all());
        session()->flash('success', 'Update Successfully');
        return redirect()->route($this->resource['route'] . '.edit', $id);
    }
    public function save_privacy_teacher(Request $request, $id)
    {
        $bank = Setting::findOrfail($id);
        $bank->update($request->all());
        session()->flash('success', 'Update Successfully');
        return redirect()->route($this->resource['route'] . '.edit', $id);
    }

    public function destroy($id)
    {
        //
    }
}
