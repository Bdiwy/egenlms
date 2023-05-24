<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CitieController extends Controller
{
    private $resources = 'cities';

    private $resource = [
        'route' => 'management.cities',
        'view' => "cities",
        'icon' => "user-secret",
        'title' => "CITIES",
        'action' => "",
        'header' => "Cities"
    ];

    public function index()
    {
        $data = City::with('country','state')->orderBy('id','ASC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Active Cities";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $country = Country::orderBy('id', 'ASC')->get();
        $states = State::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Cities';
        return view('management.views.'.$this->resource['view'].'.create',compact('country','states','resource'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'state_id' => 'required|numeric',
            'name' => 'required|string',
        ]);


        $inputs = $request->all();
        $inputs['country_code'] = Country::select('iso2')->where('id',$request->country_id)->first()->iso2;
        $citie = City::create($inputs);
        session()->flash('success','Store City Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $country = Country::orderBy('id', 'ASC')->get();
        $states = State::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit City';
        $item = City::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('country','resource','item','states'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'state_id' => 'required|numeric',
            'name' => 'required|string',
        ]);

        $inputs = $request->all();
        $inputs['country_code'] = Country::select('iso2')->where('id',$request->country_id)->first()->iso2;
        $citie = City::findOrfail($id);
        $citie->update($inputs);
        session()->flash('success','Update City Successfully');
        return redirect()->route($this->resource['route'].'.index');


    }

    public function destroy($id)
    {
        $citie = City::findOrfail($id);
        $citie->delete();
        session()->flash('success','Delete City Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }
}
