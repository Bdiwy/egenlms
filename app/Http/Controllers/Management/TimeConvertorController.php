<?php

namespace App\Http\Controllers\management;

use Carbon\Carbon;
use App\Models\Timezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TimeConvertorController extends Controller
{
    public function index(){
        $data = Timezone::all();
        return view('management.views.time-convertor.index', compact('data'));
    }

    public function convertTime(Request $request)
    {
        $fromTime = $request->input('from_time');
        $fromTimezone = $request->input('from_timezone');
        $toTimezone = $request->input('to_timezone');
    
        $datetime = Carbon::createFromFormat('H:i', $fromTime, $fromTimezone);
        $datetime->setTimezone($toTimezone);
    
        $result = $datetime->format('H:i');
    
        return response()->json(['result' => $result]);
    }
}
