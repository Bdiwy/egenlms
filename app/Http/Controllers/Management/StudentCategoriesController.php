<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Course;
use App\Models\UserCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentCategoriesController extends Controller
{
    private $resources = 'student_categories';

    private $resource = [
        'route' => 'management.student-categories',
        'view' => "student_categories",
        'icon' => "user-secret",
        'title' => "Student Categories",
        'action' => "",
        'header' => "Student Categories"
    ];


    public function index()
    {
        $data = UserCategory::StudentCategories()->orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Student Categories";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Student Categories';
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
        $course->update(['type'=>2]);
        session()->flash('success','Store Student Categories Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit Student Categories';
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
        session()->flash('success','Update Student Categories Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function destroy($id)
    {
        $Course = UserCategory::findOrfail($id);
        $Course->delete();
        session()->flash('success','Delete Student Categories Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }
}
