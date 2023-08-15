<?php
namespace App\Http\Controllers\Management;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{
    public function index(){
        return view('management.views.reports.owner');
    }
    public function statistics(){
        return view('management.statistics');


    }

    public function new_request(){
        return view('management.new_request');
    }

}
