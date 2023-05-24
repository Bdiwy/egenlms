<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LanguageController extends Controller
{
    private $resources = 'languages';

    private $resource = [
        'route' => 'management.languages',
        'view' => "languages",
        'icon' => "user-secret",
        'title' => "LANGUAGES",
        'action' => "",
        'header' => "Languages"
    ];

    public function index()
    {
        $data = Language::orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Languages";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Languages';
        return view('management.views.'.$this->resource['view'].'.create',compact('resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|max:2',
            'name' => 'required',
            'name_native' => 'required',
            'dir' => 'required|max:3',
        ]);

        $language = Language::create($request->all());
        session()->flash('success','Store language Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit Languages';
        $item = Language::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|max:2',
            'name' => 'required',
            'name_native' => 'required',
            'dir' => 'required|max:3',
        ]);

        $language = Language::findOrfail($id);
        $language->update($request->all());
        session()->flash('success','Update language Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function destroy($id)
    {
        $language = Language::findOrfail($id);
        $language->delete();
        session()->flash('success','Delete language Successfully');
        return redirect()->route($this->resource['route'].'.index');
    }
}
