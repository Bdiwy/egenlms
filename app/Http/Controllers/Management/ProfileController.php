<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Language;
use Auth;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        return view('management.views.profile.index', compact('user'));
    }

    public function edit(Request $request)
    {
        $user = Auth::user();
        return view('management.views.profile.edit', compact('user'));
    }
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|min:6',
            'username' => 'required|min:6',
            'email' => 'required|email',
            'phone' => 'required|numeric'
        ]);
        if (is_null($request->image)){
            $inputs = $request->except('image');
        } else {
            $inputs = $request->all();
        }
        $user = Auth::user();
        $user->update($inputs);
        session()->flash('success', 'Profile Updated Successfully!');
        return view('management.views.profile.index', compact('user'));
    }

    public function updateProfilePhoto() {

    }
}
