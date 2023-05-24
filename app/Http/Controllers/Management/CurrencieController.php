<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Currency;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CurrencieController extends Controller
{
    private $resources = 'currencies';

    private $resource = [
        'route' => 'management.currencies',
        'view' => "currencies",
        'icon' => "user-secret",
        'title' => "CURRENCIES",
        'action' => "",
        'header' => "Currencies"
    ];

    public function index()
    {
        $data = Currency::with('Country')->orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Countries";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function create()
    {
        $counys = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create Currency';
        return view('management.views.'.$this->resource['view'].'.create',compact('counys','resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required',
            'name' => 'required',
            'code' => 'required',
            'symbol' => 'required',
            'symbol_native' => 'required',
        ]);

        $state = Currency::create($request->all());
        session()->flash('success','Store Currency Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $counys = Country::orderBy('id', 'ASC')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit Currency';
        $item = Currency::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('counys','resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required',
            'name' => 'required',
            'code' => 'required',
            'symbol' => 'required',
            'symbol_native' => 'required',
        ]);

        $Currency = Currency::findOrfail($id);
        $Currency->update($request->all());
        session()->flash('success','Update Currency Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function destroy($id)
    {
        $Currency = Currency::findOrfail($id);
        $Currency->delete();
        session()->flash('success','Delete Currency Successfully');
        return redirect()->route($this->resource['route'].'.index');
    }
}
