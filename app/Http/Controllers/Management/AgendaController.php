<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Http\Controllers\Controller;


class AgendaController extends Controller
{

    public function show_income()
    {
        return view('management.views.accountant.index');
    }
    public function show_foreign(){
        return view('management.views.accountant.foreign');
    }

}
