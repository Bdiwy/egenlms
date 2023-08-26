<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Trial;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Storage;
use Validator;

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


    public function index(Request $request)
    {
        // Check if the 'category' parameter is provided in the URL
        $category = $request->query('role');

        // Fetch posts based on the category if it's provided
        if ($category) {
            $data = Admin::whereHas('roles', function ($query) use ($category) {
                $query->where('name', $category);
            })->orderBy('id', 'DESC')->paginate(50);
        } else {
            $data = Admin::whereHas('roles', function ($query) use ($category) {
                $query->where('name','!=', 'developer');
            })->orderBy('id', 'DESC')->paginate(50);
        }
        $resource = $this->resource;
        return view('management.views.'.$this->resources.'.index',compact('category','data', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create';
        $date = Admin::count();
        return view('management.views.'.$this->resources.'.create',compact( 'resource','date'));
    }


    public function store(Request $request)
    {
        $rules =  [
            'name' => 'required',
            'email' => 'required|email|unique:admins|unique:users',
            'password' => 'min:6',
            'image' => 'required|mimes:jpeg,jpg,png,gif',
            'role' => 'required',
            'city' => 'required',
            'country' => 'required',
            'timeZone' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()) {
            session()->flash('danger',$validator->errors()->all()[0]);
            return back();
        }

        $inputs = $request->except('image');
        if ($request->image)
        {
            $inputs['image'] =$this->uploadFile($request->image, 'users');
        }

        Admin::create($inputs);

        session()->flash('success', __('dashboard.created'));
        return redirect()->route($this->resource['route'].'.index');
    }


    public function show($id)
    {
        $data = Admin::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        return view('management.views.'.$this->resources.'.show',compact('data', 'resource'));
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = Admin::findOrFail($id);
        $date = Admin::count();
        return view('management.views.' .$this->resources. '.edit', compact('item', 'resource','date'));
    }


    public function update(Request $request, $id)
    {

        $rules =  [
            'name' => 'required',
            'email' => 'required|email|unique:admins,email,'.$id,
            'password' => 'nullable|min:6',
            'role' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif',
            'city' => 'required',
            'country' => 'required',
            'timeZone' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()) {
            session()->flash('danger',$validator->errors()->all()[0]);
            return back();
        }
        $item = Admin::find($id);
        $inputs = $request->except('image');

        if ($request->image)
        {
            if (strpos($item->image, '/uploads/') !== false) {
                $image = str_replace( asset('').'storage/', '', $item->image);
                Storage::disk('public')->delete($image);
            }
            $inputs['image'] =$this->uploadFile($request->image, 'users');
        }
        $item->update($inputs);

        session()->flash('success', __('dashboard.updated'));
        return redirect()->route($this->resource['route'].'.index');
    }


    public function destroy($id)
    {
        $item = Admin::findOrFail($id);
        if (strpos($item->image, '/uploads/') !== false) {
            $image = str_replace( asset('').'storage/', '', $item->image);
            Storage::disk('public')->delete($image);
        }
        $item->delete();
        session()->flash('danger', __('dashboard.Admin_deleted'));
        return redirect()->route($this->resource['route'].'.index');
    }

    public function multiDelete()
    {
        foreach (\request('checked') as $id)
        {
            $item = Admin::findOrFail($id);
            if (strpos($item->image, '/uploads/') !== false) {
                $image = str_replace( asset('').'storage/', '', $item->image);
                Storage::disk('public')->delete($image);
            }
            $item->delete();
        }

        session()->flash('success', __('dashboard.deleted'));
        return redirect()->route($this->resource['route'].'.index');
    }

    public function search(Request $request)
    {
        $resource = $this->resource;
        $data = Admin::where('name', 'LIKE', '%'.$request->text.'%')
            ->orWhere('email', 'LIKE', '%'.$request->text.'%')
            ->orWhere('role', 'LIKE', '%'.$request->text.'%')
            ->orWhere('city', 'LIKE', '%'.$request->text.'%')
            ->orWhere('country', 'LIKE', '%'.$request->text.'%')
            ->orWhere('timezone', 'LIKE', '%'.$request->text.'%')
            ->paginate(10);
        return view('management.views.' .$this->resources. '.index', compact('data', 'resource'));
    }
}
