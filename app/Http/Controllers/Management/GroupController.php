<?php

namespace App\Http\Controllers\Management;

use App\Models\Group;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;

class GroupController extends Controller
{
    private $resources = 'groups';
    private $resource = [
        'route' => 'management.groups',
        'view' => "groups",
        'icon' => "user-secret",
        'title' => "groups",
        'action' => "",
        'header' => "groups"
    ];

    public function index()
    {
        $resource = $this->resource;

        $data= Group::paginate(150);
        return view('management.views.'. $resource['view'].'.index',compact('data', 'resource'));
    }

    public function create()
    {
        $resource = $this->resource;
        $courses = Course::select('id','name')->get();
        $teachers = Teacher::select('id','first_name','last_name')->get();
        $students = FamilyMembers::select('id','name', 'parent_id')->with('parent')->get();
        return view('management.views.' . $resource['view'] . '.create',compact('courses','teachers', 'students'));
    }

    public function store(Request $request)
    {
        return $request;
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
