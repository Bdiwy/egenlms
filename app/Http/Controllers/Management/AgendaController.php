<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Http\Controllers\Controller;


class AgendaController extends Controller
{

    public function index()
    {
        return view('management.views.accountant.index');
    }

}
