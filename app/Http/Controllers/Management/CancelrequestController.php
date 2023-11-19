<?php

namespace App\Http\Controllers\management;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Cancel_request;
use App\Models\Class_queue;
use Auth;

class CancelrequestController extends Controller
{

    /*
    *
    * - status      => 0 -> painding # 1-> accepted # 2-> rejected
    * - type        => 1 ->auto makup # 2-> resqudual
    * - user_type   => 1-> student # 2-> teacher
    *
    */
    public function index()
    {
        $queues = Cancel_request::orderBy('status')->paginate(150);
        return view('management.views.cancelrequest.index', compact('queues'));
    }

    public function inprogress(Request $request)
    {
        $id = $request->id;
        Class_queue::find($id)->update([
            'user_deal' => Auth::user()->id,
            'status' => '1' # 0 -> still open || 1 -> in progress || 2 -> close
        ]);
        return response()->json([
            "status" => '1',
            "msg"   => "Update successfully"
        ]);
    }

    public function closequeues(Request $request)
    {
        $id = $request->id;
        Class_queue::find($id)->update([
            'user_deal' => Auth::user()->id,
            'status' => '2' # 0 -> still open || 1 -> in progress || 2 -> close
        ]);
        return response()->json([
            "status" => '1',
            "msg"   => "Update successfully"
        ]);
    }

    public function reversequeues(Request $request)
    {
        $id = $request->id;
        Class_queue::find($id)->update([
            'user_deal' => null,
            'status' => '0' # 0 -> still open || 1 -> in progress || 2 -> close
        ]);
        return response()->json([
            "status" => '1',
            "msg"   => "Update successfully"
        ]);
    }

    public function deletequeues(Request $request)
    {
        $id = $request->id;

        Class_queue::find($id)->delete();
        return response()->json([
            "status" => '1',
            "msg"   => "Deleted successfully"
        ]);
    }
}
