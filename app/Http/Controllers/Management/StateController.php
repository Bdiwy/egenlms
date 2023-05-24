<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StateController extends Controller
{
    private $resources = 'states';

    private $resource = [
        'route' => 'management.states',
        'view' => "states",
        'icon' => "user-secret",
        'title' => "States",
        'action' => "",
        'header' => "States"
    ];

    public function index()
    {
        $data = State::with('country')->orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Active States";
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $country = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create State';
        return view('management.views.'.$this->resources.'.create',compact('country','resource'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'name' => 'required|string',
        ]);
        $inputs = $request->all();
        $inputs['country_code'] = Country::select('iso2')->where('id',$request->country_id)->first()->iso2;
        State::create($inputs);
        session()->flash('success','Store States Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $country = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit State';
        $item = State::findOrFail($id);
        return view('management.views.'.$this->resources.'.edit',compact('country','resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required|numeric',
            'name' => 'required|string',
        ]);
        $inputs = $request->all();
        $inputs['country_code'] = Country::select('iso2')->where('id',$request->country_id)->first()->iso2;

        $state = State::findOrfail($id);
        $state->update($inputs);

        session()->flash('success','Update States Successfuly');
        return redirect()->route($this->resource['route'].'.index');

    }

    public function destroy($id)
    {
        $state = State::findOrfail($id);
        $state->delete();
        session()->flash('success','Delete States Successfully');
        return redirect()->route($this->resource['route'].'.index');
    }
}
