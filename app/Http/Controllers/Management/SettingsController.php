<?php

namespace App\Http\Controllers\Management;

use App\Models\Country;
use App\Models\Setting;
use App\Models\Timezone;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;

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
    public function whatsapp(){
        return view('management.views.'.$this->resource['view'].'.whatsapp');
    }
    public function emails(){
        return view('management.views.'.$this->resource['view'].'.emails');
    }
    public function backup(){
        return view('management.views.'.$this->resource['view'].'.backup');
    }
    public function SocilaMedia(){
        return view('management.views.'.$this->resource['view'].'.socialmedia');
    }
    public function notification(){
        return view('management.views.'.$this->resource['view'].'.notification');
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
        $countries = Country::select('name','id')->get();
        $timezones = Timezone::all();

        return view('management.views.settings.index',compact(
            'resource','item', 'countries', 'timezones'
        ));
    }

    public function update(Request $request, $id)
    {
        // return $request;
        $bank = Setting::findOrfail($id);
        $innputs = $request->only('logo','company_name','phone','whatsapp','email_info','group_id','address','country','city','timezone');
        $innputs['city'] = State::select('name')->find($request->city)->name;
        $innputs['country'] = Country::select('name')->find($request->country)->name;
        if($request->has('logo')) {
            $filename = $this->uploadFile($request->logo, 'uploads');
            $innputs['logo'] = $filename; 
        }

        $bank->update($innputs);
        session()->flash('success', 'Update Successfully');
        return redirect()->route($this->resource['route'] . '.edit',$id);
    }
    public function save_privacy(Request $request,$id)
    {
        $bank = Setting::findOrfail($id);
        $bank->update($request->all());
        session()->flash('success', 'Update Successfully');
        return redirect()->route($this->resource['route'] . '.edit', $id);
    }
    public function save_privacy_teacher(Request $request,$id)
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
