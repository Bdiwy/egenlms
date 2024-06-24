<?php

namespace App\Http\Controllers\Management;

use Google\Service\Bigquery\Resource\Models;
use Google\Service\TPU\ActiveData;
use Validator;
use App\Models\Role;
use App\Models\User;
use App\Models\Admin;
use Spatie\Activitylog\Models\Activity;
use App\Models\Trial;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private $resources = 'admins';
    private $resource = [
        'route' => 'management.admins',
        'view' => "admins",
        'icon' => "user-secret",
        'title' => "ADMINS",
        'action' => "",
        'header' => "Admins"
    ];

    public function appear(Request $request, $id)
    {
        $types = $request->query('action');
        $ty = $request->query('type');
        $resource = $this->resource;
        if (is_null($ty)) {
            if (is_null($types) || $types == "all") {
                $timeline = Activity::where('causer_id', $id)->orderBy('id', 'DESC')->paginate(150);
                $titlelabel = "All Activity ";
            } elseif ($types == "course") {
                $timeline = Activity::where('causer_id', $id)->where('log_name', 'MemberCourses')->orderBy('id', 'DESC')->paginate(150);
                $titlelabel = "Course Activity";
            } elseif ($types == "Parent") {
                $timeline = Activity::where('causer_id', $id)->where('log_name', 'Parent')->orderBy('id', 'DESC')->paginate(150);
                $titlelabel = "Parent Activity";
            } elseif ($types == "Login") {
                $timeline = Activity::where('causer_id', $id)->where('log_name', 'Login')->where('description', 'login')->orderBy('id', 'DESC')->paginate(150);
                $titlelabel = "Login Activity ";
            } elseif ($types == "Teacher") {
                $timeline = Activity::where('causer_id', $id)->where('log_name', 'Teacher')->orderBy('id', 'DESC')->paginate(150);
                $titlelabel = "Teacher Activity";
            } elseif ($types == "class") {
                $timeline = Activity::where('causer_id', $id)->where('log_name', 'Classes')->orderBy('id', 'DESC')->paginate(150);
                $titlelabel = "Class Activity";
            }
        } else {
            if (!is_null($ty)) {
                if ($types == "all" || is_null($types)) {
                    if ($ty=='all'){
                        $timeline = Activity::where('causer_id', $id)->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "All Activity ";
                    }else{
                        $timeline = Activity::where('causer_id', $id)->where('description', $ty)->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "All Activity ";

                    }
                } elseif ($types == "course") {
                    if ($ty=='all'){
                        $timeline = Activity::where('causer_id', $id)->where('log_name', 'MemberCourses')->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "Course Activity $ty";
                    }else {
                        $timeline = Activity::where('causer_id', $id)->where('log_name', 'MemberCourses')->where('description', $ty)->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "Course Activity $ty";
                    }
                } elseif ($types == "Parent") {
                    if ($ty=='all'){
                        $timeline = Activity::where('causer_id', $id)->where('log_name', 'Parent')->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "Parent Activity $ty";
                    }else {
                        $timeline = Activity::where('causer_id', $id)->where('log_name', 'Parent')->where('description', $ty)->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "Parent Activity $ty";
                    }

                } elseif ($types == "Login") {
                    if ($ty=='all'){
                        $timeline = Activity::where('causer_id', $id)->where('log_name', 'Login')->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "Login Activity ";
                    }else {
                        $timeline = Activity::where('causer_id', $id)->where('log_name', 'Login')->where('description', $ty)->orderBy('id', 'DESC')->paginate(150);
                        $titlelabel = "Login Activity ";
                    }

                } elseif ($types == "Teacher") {
                    $timeline = Activity::where('causer_id', $id)->where('log_name', 'Teacher')->where('description', $ty)->orderBy('id', 'DESC')->paginate(150);
                    $titlelabel = "Teacher Activity $ty";
                } elseif ($types == "class") {
                    $timeline = Activity::where('causer_id', $id)->where('log_name', 'Classes')->where('description', $ty)->orderBy('id', 'DESC')->paginate(150);
                    $titlelabel = "Class Activity $ty";
                }
            }
        }

        return view('management.views.' . $this->resources . '.indexForMember', compact('timeline', 'resource', 'titlelabel', 'id', 'types'));
    }

    public function suportindex(Request $request)
    {
        // return User::with('roles')->get();
        // Check if the 'category' parameter is provided in the URL
        $category = $request->query('role');
        if ($category == 'developer' || $category == 'owner') {
            $data = User::with('roles')->whereHas('roles', function ($query) {
                $query->where([['name', '!=', 'developer'], ['name', '!=', 'owner']]);
            })->orderBy('id', 'ASC')->paginate(50);
            $resource = $this->resource;
            return view('management.views.' . $this->resources . '.index', compact('category', 'data', 'resource'));
        }
        // Fetch posts based on the category if it's provided
        if (!empty($category)) {
            $data = User::whereHas('roles', function ($query) use ($category) {
                $query->where('name', $category);
            })->orderBy('id', 'ASC')->paginate(50);
        } else {
            $data = User::with('roles')->whereHas('roles', function ($query) {
                $query->where([['name', '!=', 'developer'], ['name', '!=', 'owner']]);
            })->orderBy('id', 'ASC')->paginate(50);
        }


        $resource = $this->resource;
        return view('management.views.' . $this->resources . '.index', compact('category', 'data', 'resource'));
    }

    public function index(Request $request)
    {
        // return User::with('roles')->get();
        // Check if the 'category' parameter is provided in the URL
        $category = $request->query('role');
        if ($category == 'developer' || $category == 'owner') {
            $data = User::with('roles')->whereHas('roles', function ($query) {
                $query->where([['name', '!=', 'developer'], ['name', '!=', 'owner']]);
            })->orderBy('id', 'ASC')->paginate(50);
            $resource = $this->resource;
            return view('management.views.' . $this->resources . '.index', compact('category', 'data', 'resource'));
        }
        // Fetch posts based on the category if it's provided
        if (!empty($category)) {
            $data = User::whereHas('roles', function ($query) use ($category) {
                $query->where('name', $category);
            })->orderBy('id', 'ASC')->paginate(50);
        } else {
            $data = User::with('roles')->whereHas('roles', function ($query) {
                $query->where([['name', '!=', 'developer'], ['name', '!=', 'owner']]);
            })->orderBy('id', 'ASC')->paginate(50);
        }


        $resource = $this->resource;
        return view('management.views.' . $this->resources . '.index', compact('category', 'data', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create';
        // $roles =  Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->with('permissions')->get();
        $roles = Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->get();
        // $permisions = Permission::orderBy('id', 'ASC')->get();

        return view('management.views.' . $this->resources . '.create', compact('resource', 'roles'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'username' => 'required|string|unique:users',
            'password' => 'min:6',
            'role' => 'required',
            'phone' => 'required',
            'status' => 'required',
            'salary' => 'required',
        ]);
        DB::beginTransaction();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'phone' => $request->phone,
            'status' => $request->status,
            'image' => "https://ui-avatars.com/api/?name=" . $request->name . "&background=random&rounded=true&bold=true&uppercase=true",
            'salary' => $request->salary,

        ]);
        $user->attachRole($request->role);
        // if ($request->has('permisions') && is_array($request->input('permisions')) && count($request->input('permisions')) > 0) {
        //     $user->attachPermissions($request->permisions);
        // }
        passwordsUpdate::updateOrCreate(
            [
                'user_id' => $user->id,
                'user_type' => '1'
            ],
            ['password' => $user->password]
        );
        DB::commit();

        session()->flash('success', "Create successfully");
        return redirect()->route($this->resource['route'] . '.index');

        DB::rollBack();
        session()->flash('danger', "Error try again");
        return redirect()->route($this->resource['route'] . '.index');

    }

    public function addpermission($id)
    {
        // return $roles =  Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->with('permissions')->get();
        $roles = Permission::with('options')->whereNull('section_id')->get();
        $resource = $this->resource;
        $item = User::with('roles', 'permissions')->findOrFail($id);

        return view('management.views.' . $this->resources . '.permissions', compact('roles', 'resource', 'item'));
    }

    public function addpermissionstore(Request $request)
    {
        // return $request;
        $request->validate([
            'userID' => 'required',
            'permisions' => 'required|array|min:1'
        ]);

        $id = $request->userID;

        $item = User::find($id);
        $item->syncPermissions($request->permisions);

        session()->flash('success', "Edit permissions successfully");
        return redirect()->route($this->resource['route'] . '.index');


    }


    public function show($id)
    {
        $data = User::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        return view('management.views.' . $this->resources . '.show', compact('data', 'resource'));
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = User::with('roles', 'permissions')->findOrFail($id);
        $roles = Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->get();
        $permisions = Permission::orderBy('id', 'ASC')->get();

        return view('management.views.' . $this->resources . '.edit', compact('item', 'roles', 'permisions', 'resource'));
    }

    public function editOwner($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = User::findOrFail($id);
        return view('management.views.' . $this->resources . '.changeowner', compact('item', 'resource'));
    }

    public function updateOwner(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'phone' => 'required',
        ]);


        $item = User::find($id);

        $item->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'phone' => $request->phone,
            'image' => "https://ui-avatars.com/api/?name=" . $request->name . "&background=random&rounded=true&bold=true&uppercase=true",
            'salary' => "0",
            'ownerstatus' => '1'

        ]);
        passwordsUpdate::updateOrCreate(
            [
                'user_id' => $id,
                'user_type' => '3'
            ],
            ['password' => $request->password]
        );

        session()->flash('success', "Update successfully");
        return redirect()->back();
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required',
            'phone' => 'required',
            'status' => 'required',
            'salary' => 'required',

        ]);


        $item = User::find($id);

        $item->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'phone' => $request->phone,
            'status' => $request->status,
            'image' => "https://ui-avatars.com/api/?name=" . $request->name . "&background=random&rounded=true&bold=true&uppercase=true",
            'salary' => $request->salary


        ]);
        $item->roles()->sync($request->role);
        // $item->syncPermissions($request->permisions);

        session()->flash('success', "Update successfully");
        return redirect()->route($this->resource['route'] . '.index');
    }


    public function destroy($id)
    {
        $item = User::findOrFail($id);
        if (strpos($item->image, '/uploads/') !== false) {
            $image = str_replace(asset('') . 'storage/', '', $item->image);
            Storage::disk('public')->delete($image);
        }
        $item->delete();
        session()->flash('success', "Deleted successfully");
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function multiDelete()
    {
        foreach (\request('checked') as $id) {
            $item = User::findOrFail($id);
            if (strpos($item->image, '/uploads/') !== false) {
                $image = str_replace(asset('') . 'storage/', '', $item->image);
                Storage::disk('public')->delete($image);
            }
            $item->delete();
        }

        session()->flash('success', __('dashboard.deleted'));
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function search(Request $request)
    {
        $resource = $this->resource;
        $data = User::where('name', 'LIKE', '%' . $request->text . '%')
            ->orWhere('email', 'LIKE', '%' . $request->text . '%')
            ->orWhere('role', 'LIKE', '%' . $request->text . '%')
            ->orWhere('city', 'LIKE', '%' . $request->text . '%')
            ->orWhere('country', 'LIKE', '%' . $request->text . '%')
            ->orWhere('timezone', 'LIKE', '%' . $request->text . '%')
            ->paginate(10);
        return view('management.views.' . $this->resources . '.index', compact('data', 'resource'));
    }
}
