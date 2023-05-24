<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CountriesController extends Controller
{
    private $resources = 'countries';

    private $resource = [
        'route' => 'management.countries',
        'view' => "countries",
        'icon' => "user-secret",
        'title' => "Countries",
        'action' => "",
        'header' => "Countries"
    ];

    public function index()
    {
        $data = Country::orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Countries";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Country';
        return view('management.views.'.$this->resource['view'].'.create',compact('resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'iso2' => 'required|max:2',
            'name' => 'required',
            'phone_code' => 'required',
            'iso3' => 'required|max:3',
            'region' => 'required',
            'subregion' => 'required',
        ]);

        Country::create($request->all());
        session()->flash('success','Store Country Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }

    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit Country';
        $item = Country::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'iso2' => 'required|max:2',
            'name' => 'required',
            'phone_code' => 'required',
            'iso3' => 'required|max:3',
            'region' => 'required',
            'subregion' => 'required',
        ]);

        $country = Country::findOrfail($id);
        $country->update($request->all());
        session()->flash('success','Update Country Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }

    public function destroy($id)
    {
        $country = Country::findOrfail($id);
        $country->delete();
        session()->flash('success','Delete Country Successfully');
        return redirect()->route($this->resource['route'].'.index');
    }
}
