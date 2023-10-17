<?php

namespace App\Http\Controllers\management;

use Carbon\Carbon;
use App\Models\Timezone;
use Illuminate\Http\Request;
use App\Models\TimeConvertor;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TimeConvertorController extends Controller
{
    public function index(){
        $data = Timezone::select('name')->get();
        $TimeConvertor = TimeConvertor::select('timezone')->get();
        return view('management.views.time-convertor.index', compact('data', 'TimeConvertor'));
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
    public function convert (Request $request) {
        // return $request;
        // str_replace('')
        if ($request->type == '1') {

            $fromTime = $request->time;
            $fromTimezone = $request->from;
            $toTimezone = $request->to;
            
            $datetime = Carbon::createFromFormat('H:i', $fromTime, $fromTimezone);
            $datetime->setTimezone($toTimezone);
            
            $result = $datetime->format('h:i A');
            
            return response()->json(['result' => $result]);
        } else {
            $fromTime = $request->time;
            $fromTimezone = $request->from;
            $toTimezone = $request->to;

            $datetime = Carbon::createFromFormat('H:i', $fromTime, $fromTimezone);
            $datetime->setTimezone($toTimezone);

            $result = $datetime->format('h:i A');

            TimeConvertor::updateOrInsert(['timezone'=>$toTimezone],['timezone'=>$toTimezone]);

            return response()->json(['result' => $result]);
        }



    }
}
