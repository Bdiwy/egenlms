<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Transaction;


class AgendaController extends Controller
{

    public function show_income()
    {
        $data = Transaction::where('type','1')->paginate(100);
        return view('management.views.accountant.index',compact('data'));
    }
    public function show_foreign(){
        $data = Transaction::where('type','2')->paginate(100);
        return view('management.views.accountant.foreign',compact('data'));
    }

}
