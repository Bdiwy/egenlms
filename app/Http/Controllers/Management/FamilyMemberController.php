<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\FamilyMembers;
use App\Models\Language;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Trial;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Storage;

class FamilyMemberController extends Controller
{

    private $resources = 'members';
    private $resource = [
        'route' => 'management.members',
        'view' => "members",
        'icon' => "user-secret",
        'title' => "Families Members",
        'action' => "",
        'header' => "Families Members"
    ];

    public function index()
    {
//        return $data = FamilyMembers::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = FamilyMembers::orderBy('id', 'DESC')->with(
            ['parent' => function ($query) {
            $query->get('first_name');
        }])->paginate(100);
        $resource = $this->resource;
        return view('management.views.'.$this->resource['view'] .'.index',compact('data', 'resource'));
    }

    public function create($id)
    {

        $resource = $this->resource;
        $parent_id = $id;
        $resource['action'] = 'Create Child';
        $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::select('id','name')->get();
        $teachers = Teacher::select('id','last_name','first_name')->get();

        return view('management.views.'.$this->resource['view'].'.create',compact('resource','parent_id','languages','courses','teachers'));

    }

    public function store(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|string',
            'language' => 'required|numeric',
            'age' => 'required|numeric',
            'gender' => 'required|string',
            'teacher_note' => 'nullable|string',
            'admin_note' => 'nullable|string',
            'active_course' => 'required|numeric',
            'additional_course' => 'nullable',
        ]);

        $inputs = $request->only(['name','language','age','gender','teacher_note','admin_note']);

        $inputs['parent_id'] = $id;
        $inputs['active_course_id'] = $request->active_course;
        $inputs['additional_course_id'] = $request->additional_course;

        $memebrs = FamilyMembers::create($inputs);

        if ($request->has('hasTrial') and $request->hasTrial == 'on') {
            $request->validate([
                'date' => 'required|date',
                'time' => 'required',
                'teacher_id' => 'required|numeric',
                'duration' => 'required|numeric',
                'accounting_statement' => 'required|numeric', # 1-> paid ** 2-> paid if contaunio ** 3-> free
            ]);

            $inputTrial = $request->only('date','time','teacher_id','duration','accounting_statement');
            $inputTrial['student_id'] = $memebrs->id;
            $inputTrial['status'] = '1';
            Trial::create($inputTrial);

        }

        session()->flash('success', "Added successfully");
        return redirect()->route('management.families.show',$id);
    }

    public function show($id)
    {
        $UserInfo = FamilyMembers::findOrFail($id);
        $data['UserInfo'] = $UserInfo;
        $resource = $this->resource;
        $resource['action'] = 'Show';
        return view('management.views.'.$this->resources.'.show',compact('data', 'resource'));
    }

    public function edit($user,$id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $familyMember = FamilyMembers::findOrFail($id);
        $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::select('id','name')->get();

        $parent_id = $user;
        $item = $familyMember;
        return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'parent_id','resource','languages','courses'));

    }

    public function update(Request $request ,$user, $id)
    {
        $request->validate([
            'name' => 'required',
            'language' => 'required|numeric',
            'age' => 'required|numeric',
            'gender' => 'required',
            'teacher_note' => 'nullable',
            'admin_note' => 'nullable',
            'active_course' => 'required|numeric',
            'additional_course' => 'nullable',
        ]);

        $inputs = $request->except(['active_course','additional_course']);


        $inputs['active_course_id'] = $request->active_course;
        $inputs['additional_course_id'] = $request->additional_course;
        $item = FamilyMembers::find($id);

        $inputs['parent_id'] = $user;

        $item->update($inputs);

        session()->flash('success', "Edit successfully");

        return redirect()->route('management.families.show',$user);

    }


    public function destroy($id)
    {
        $student = FamilyMembers::withTrashed()->find($id);

        if (is_null($student->deleted_at)) {
            $student->delete();

            session()->flash('success', "Deleted successfully");
        } else {
            $student->forceDelete();
            session()->flash('success', "Force delete successfully");
        }
        return back();
    }
}
