<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Language;
use Auth;
use Request;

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
}
