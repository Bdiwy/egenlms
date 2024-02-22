<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\passwordsUpdate;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Language;
use Auth;

class ProfileController extends Controller
{

    private $resources = 'profile';
    private $resource = [
        'route' => 'student.profile',
        'view' => "profile",
        'icon' => "user-secret",
        'title' => "Profile",
        'action' => "",
        'header' => "Profile"
    ];

    public function index(Request $request)
    {
        $user = Auth::guard('student')->user();
        $resource = $this->resource;
        $resource['action'] = 'index';
        $password = passwordsUpdate::select('password')->where([['user_id', $user->id], ['user_type', 1]])->first()->password;
        return view('student.views.profile.index', compact('user', 'resource', 'password'));
    }

    public function edit(Request $request)
    {
        $user = Auth::guard('student')->user();
        $resource = $this->resource;
        $resource['action'] = 'edit';
        $password = passwordsUpdate::select('password')->where([['user_id', $user->id], ['user_type', 1]])->first()->password;
        return view('student.views.profile.edit', compact('user', 'resource', 'password'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:6',
            'last_name' => 'required|min:6',
            'email' => 'required|email',
            'password' => 'required|string',
            'image' => 'nullable|file',
            'onlineImage' => 'nullable|string'
        ]);

        $inputs = $request->except('image', 'onlineImage');

        if (!is_null($request->image) && $request->hasFile('image') && $request->file('image')->isValid()) {
            $path = asset("storage/" . $this->uploadFile($request->file('image'), 'uploads/users'));
            $inputs['image'] = $path;
        } else if (!is_null($request->onlineImage) && $request->has('onlineImage')) {
            $inputs['image'] = $request->onlineImage;
        }

        $user = Auth::guard('student')->user();
        $user->update($inputs);
        $resource = $this->resource;
        $resource['action'] = 'index';
        $password = passwordsUpdate::select('password')->where([['user_id', $user->id], ['user_type', 1]])->first()->password;
        session()->flash('success', 'Profile Updated Successfully!');
        return view('student.views.profile.index', compact('user', 'resource', 'password'));
    }
}
