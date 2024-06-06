<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Course;
use App\Models\MemberCourseDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    private $resources = 'courses';

    private $resource = [
        'route' => 'management.courses',
        'view' => "courses",
        'icon' => "user-secret",
        'title' => "COURSES",
        'action' => "",
        'header' => "Courses"
    ];


    public function index()
    {
        $data = Course::orderBy('id','DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Courses";
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Courses';
        return view('management.views.'.$this->resource['view'].'.create',compact('resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'name_ar' => 'nullable|string',
        ]);

        $course = Course::create($request->all());
        session()->flash('success','Store Courses Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit Courses';
        $item = Course::findOrFail($id);
        return view('management.views.'.$this->resource['view'].'.edit',compact('resource','item'));
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required',
            'name_ar' => 'nullable|string',
        ]);
        $Course = Course::findOrfail($id);
        $Course->update(['name'=>request('name'),'name_ar'=>request('name_ar')]);
        session()->flash('success','Update Courses Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function destroy($id)
    {
        $Course = Course::findOrfail($id);
        $class = MemberCourseDetails::where('active_course_id',$id)->count();
        if ($class > 0) {
            session()->flash('danger', "Can't delete, there are active classes ");
            return redirect()->route($this->resource['route'] . '.index');
        } else {

            $Course->delete();
            session()->flash('success','Delete Courses Successfully');
            return redirect()->route($this->resource['route'].'.index');
        }

    }
}
