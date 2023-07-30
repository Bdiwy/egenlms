<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class LibraryController extends Controller
{
    public function index(){
        return view('management.views.library.index');
    }

    public function create(){
        return view('management.views.library.create');
    }
}
