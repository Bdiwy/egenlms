<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Course;
use App\Models\UserCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeacherCategoriesController extends Controller
{
    private $resources = 'teacher_categories';

    private $resource = [
        'route' => 'management.teacher-categories',
        'view' => "teacher_categories",
        'icon' => "user-secret",
        'title' => "Teacher Categories",
        'action' => "",
        'header' => "Teacher Categories"
    ];


    public function index()
    {
        $data = UserCategory::TeacherCategories()->orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Teacher Categories";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Teacher Categories';
        return view('management.views.'.$this->resource['view'].'.create',compact('resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'string',
            'status' => 'required',

        ]);

        $course = UserCategory::create($request->all());
        $course->update(['type'=>1]);
        session()->flash('success','Store Teacher Categories Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit Teacher Categories';
        $item = UserCategory::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('resource','item'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'string',
            'status' => 'required',

        ]);

        $Course = UserCategory::findOrfail($id);
        $Course->update($request->all());
        session()->flash('success','Update Teacher Categories Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function destroy($id)
    {
        $Course = UserCategory::findOrfail($id);
        $Course->delete();
        session()->flash('success','Delete Teacher Categories Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }
}
