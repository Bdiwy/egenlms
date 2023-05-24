<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Timezone as ModelsTimezone;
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
        $data =ModelsTimezone::with('Country')->orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Timezones";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $counys = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create Tiemzone';
        return view('management.views.' . $this->resource['view'] . '.create', compact('counys', 'resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'name' => 'required',
        ]);

        $Country = ModelsTimezone::create($request->all());
        session()->flash('success','Store Timezone Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $counys = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit Tiemzone';
        $item = ModelsTimezone::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('counys','resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'name' => 'required',
        ]);

        $Timezone = ModelsTimezone::findOrfail($id);
        $Timezone->update($request->all());
        session()->flash('success','Update Timezone Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function destroy($id)
    {
        $Timezone = ModelsTimezone::findOrfail($id);
        $Timezone->delete();
        session()->flash('success','Delete Timezone Successfully');
        return redirect()->route($this->resource['route'].'.index');
    }
}
