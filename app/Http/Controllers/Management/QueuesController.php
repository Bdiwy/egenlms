<?php

namespace App\Http\Controllers\management;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Class_queue;

class QueuesController extends Controller
{
    public function index(){
        $queues = Class_queue::all();
        return view('management.views.queues.index', compact('queues'));
    }

}
