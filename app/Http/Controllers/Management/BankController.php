<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BankController extends Controller
{
    private $resources = 'banks';

    private $resource = [
        'route' => 'management.banks',
        'view' => "banks",
        'icon' => "user-secret",
        'title' => "BANKS",
        'action' => "",
        'header' => "Banks"
    ];

    public function index()
    {
        $data = Bank::orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Banks list";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Bank';
        return view('management.views.'.$this->resource['view'] .'.create',compact('resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $bank = Bank::create($request->all());
        session()->flash('success','Store Bank Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit Bank';
        $item = Bank::findOrFail($id);
        return view('management.views.'.$this->resource['view'] .'.edit',compact('resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([

            'name' => 'required',
        ]);

        $bank = Bank::findOrfail($id);
        $bank->update($request->all());
        session()->flash('success','Update Bank Successfully');
        return redirect()->route($this->resource['route']. '.index');

    }

    public function destroy($id)
    {
        $bank = Bank::findOrfail($id);
        $bank->delete();
        session()->flash('success','Delete Bank Successfully');
        return redirect()->route($this->resource['route']. '.index');

    }
}
