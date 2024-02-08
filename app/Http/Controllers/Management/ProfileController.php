<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Auth;
use Request;

class ProfileController extends Controller
{
    public function index(Request $request) {
        $user = Auth::user();
        $action = "show";
        return view('management.views.profile.index', compact('user', 'action'));
    }
}
