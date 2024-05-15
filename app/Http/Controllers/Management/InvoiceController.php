<?php

namespace App\Http\Controllers\Management;

use App\Models\MemberCourseDetails;
use App\Models\Payment_mode;
use App\Models\Teacher;
use Carbon\Carbon;
use App\Models\Group;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\fmcToken;
use App\Mail\InvoiceEmail;
use Carbon\CarbonTimeZone;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
use Exception;
use Illuminate\Http\Request;
use App\Exports\InvoicesExport;
use App\Models\passwordsUpdate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    private $resources = 'Invoices';

    private $resource = [
        'route' => 'management.invoices',
        'view' => "invoices",
        'icon' => "user-secret",
        'title' => "Invoices",
        'action' => "",
        'header' => "Invoices"
    ];

    public function index(Request $request)
    {
        $resource = $this->resource;
        $titleOfTable = $resource['title'];
        $status = $request->query('status');
        $dat_range = $request->query('date_range');
        $filter = '';
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $array_of_dates = explode(' - ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
if ($request->has('date_range')){
    if ($request->has('date_range')) {
        $from_date = explode(' - ', $request->date_range)[0];
        $to_date = explode(' - ', $request->date_range)[1];
        $filter = "&date_range=$from_date+-+$to_date";
    }
       $date = \DateTime::createFromFormat('m/d/Y', $from_date);
    $formattedDate = $date->format('Y-m-d');
    $from_date =$formattedDate;
    $date = \DateTime::createFromFormat('m/d/Y', $to_date);
    $formattedDate = $date->format('Y-m-d');
    $to_date =$formattedDate;
// Format the date as 'Y-m-d'

    if ($status == 'SoftDelete') {
        $data = Invoice::onlyTrashed()
            ->orderBy('id')
            ->where('belong_to', null)
            ->whereBetween('due_date', [$from_date, $to_date])
            ->paginate(50);
        $titleOfTable = "Deleted Invoices";

    } else {
        $titleOfTable = $status . " Invoices";
        if ($status == "All") {
            $data = Invoice::where('belong_to', null)
                ->orderBy('id')
                ->whereBetween('due_date', [$from_date, $to_date])
                ->paginate(50);
        } else {
            if ($status == "Paid") {
                $stat = 1;
                $data = Invoice::where([['status', $stat], ["belong_to", null]])
                    ->orderBy('id')
                    ->whereBetween('due_date', [$from_date, $to_date])
                    ->paginate(50);
            } elseif ($status == "Unpaid") {
                $stat = 0;
                $data = Invoice::where([['status', $stat], ["belong_to", null]])
                    ->orderBy('id')
                    ->whereBetween('due_date', [$from_date, $to_date])
                    ->paginate(50);
            }else{
//                    return "$from_date";
                $data = Invoice::where("belong_to", null)
                    ->orderBy('id')
                    ->whereBetween('due_date', [$from_date, $to_date])
                    ->paginate(50);
            }

        }
    }
    $Paid=0;
    $Unpaid=0;
    $all=0;
    foreach ($data as $item) {
        if ($item->status == '0' )
            $Unpaid += 1;
        elseif ($item->status == '1') {
            $Paid += 1;
        }
    }
    $all =  $Paid +$Unpaid;
    $SoftDelete=0;
    $data2 = Invoice::onlyTrashed()
        ->orderBy('id')
        ->where('belong_to', null)
        ->whereBetween('due_date', [$from_date, $to_date])
        ->paginate(50);

    foreach ($data2 as $ite){
        $SoftDelete++;
    }
    return view('management.views.' . $this->resource['view'] . '.index', compact('data','all','SoftDelete','Unpaid','Paid','status','filter', 'titleOfTable', 'resource'));


}
 else{

     if ($status == 'SoftDelete') {
         $data = Invoice::onlyTrashed()
             ->orderBy('id')
             ->where('belong_to', null)
//                ->whereBetween('due_date', [$from_date, $to_date])
             ->paginate(50);
         $titleOfTable = "Deleted Invoices";

     } else {
         $titleOfTable = $status . " Invoices";
         if ($status == "All") {
             $data = Invoice::where('belong_to', null)
                 ->orderBy('id')
//                    ->whereBetween('due_date', [$from_date, $to_date])
                 ->paginate(50);
         } else {
             if ($status == "Paid") {
                 $stat = 1;
                 $data = Invoice::where([['status', $stat], ["belong_to", null]])
                     ->orderBy('id')
//                        ->whereBetween('due_date', [$from_date, $to_date])
                     ->paginate(50);
             } elseif ($status == "Unpaid") {
                 $stat = 0;
                 $data = Invoice::where([['status', $stat], ["belong_to", null]])
                     ->orderBy('id')
//                        ->whereBetween('due_date', [$from_date, $to_date])
                     ->paginate(50);
             }else{
                 $data = Invoice::with('manual_invoices')->where('serial', '!=', null)->orderBy('id', 'DESC')->paginate(100);
             }

         }
     }
        $data2 = Invoice::onlyTrashed()
         ->orderBy('id')
         ->where('belong_to', null)
//            ->whereBetween('due_date', [$from_date, $to_date])
         ->paginate(50);
     $SoftDelete=0;
     $datas = Invoice::with('manual_invoices')->where('serial', '!=', null)->orderBy('id', 'DESC')->paginate(100);
     foreach ($data2 as $item) {
         $SoftDelete += 1;
     }
     $Paid=0;
     $Unpaid=0;
     $all=0;
     foreach ($datas as $item) {
         if ($item->status == '0' )
             $Unpaid += 1;
         elseif ($item->status == '1') {
             $Paid += 1;
         }

     }
     $all = $Paid +$Unpaid;
     return view('management.views.' . $this->resource['view'] . '.index', compact('data','all','SoftDelete','Unpaid','Paid','titleOfTable','filter', 'resource'));

 }

     }

    public function monthlyInvoices(Request $request)
    {
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $flatpicker = "['" . $today . "']";

        if ($request->has('date')) {
            $array_of_dates = explode(' to ', $request->date);
            $count_of_array_of_dates = count($array_of_dates);
            if ($count_of_array_of_dates == 1) {
                $from_date = $array_of_dates[0];
                $to_date = $from_date;
                $flatpicker = "['" . $from_date . "']";
            } else {
                $from_date = $array_of_dates[0];
                $to_date = $array_of_dates[1];
                $flatpicker = "['" . $from_date . "','" . $to_date . "']";
            }

            $data = Student::whereBetween('invoice_day', [Carbon::parse($from_date)->day, Carbon::parse($to_date)->day])
                ->orderBy('id', 'DESC')
                ->paginate(100);
        } else {
            $data = Student::where('invoice_day', date('d'))
                ->orderBy('id', 'DESC')
                ->paginate(100);
        }

        $resource = $this->resource;
        $titleOfTable = "Monthly Invoices";
        return view('management.views.' . $this->resource['view'] . '.monthly_invoices', compact('data', 'titleOfTable', 'resource', 'flatpicker'));
    }

    // ShowParentInvoice
    public function ShowParentInvoice($student_id)
    {

        $student = Student::find($student_id);
        $data = Invoice::where('student_id', $student->id)->orderBy('id', 'DESC')->paginate(50);
        $resource = $this->resource;
        $titleOfTable = $resource['title'];
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function oneScope($id)
    {
        if ($id == 'SoftDelete') {
            $data = Invoice::onlyTrashed()->orderBy('id')->where("belong_to", null)->paginate(50);
            $titleOfTable = "Deleted Invoices";
        } else {
            $titleOfTable = $id . " Invoices";
            if ($id == "All") {
                $data = Invoice::where("belong_to", null)->orderBy('id')->paginate(50);
            } else {
                if ($id == "Paid") {
                    $status = 1;
                } elseif ($id == "Unpaid") {
                    $status = 0;
                }
                $data = Invoice::where([['status', $status], ["belong_to", null]])->orderBy('id')->paginate(50);
            }
        }
        $resource = $this->resource;

        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }
    public function fillter_day(Request $request)
    {
        $resource = $this->resource;
        $titleOfTable =  $this->resource['title'];
        $status = $request->query('status');
        $dat_range = $request->query('date_range');
        $filter = '';
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $array_of_dates = explode(' - ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        $dataall = Invoice::where("belong_to", null)
            ->orderBy('id')
            ->get();
        if ($request->has('date_range')) {
                $from_date = explode(' - ', $request->date_range)[0];
                $to_date = explode(' - ', $request->date_range)[1];
              $filter = "&date_range=$from_date+-+$to_date";
        }
        $date = \DateTime::createFromFormat('m/d/Y', $from_date);
        $formattedDate = $date->format('Y-m-d');
        $from_date =$formattedDate;
        $date = \DateTime::createFromFormat('m/d/Y', $to_date);
        $formattedDate = $date->format('Y-m-d');
        $to_date =$formattedDate;
// Format the date as 'Y-m-d'

        if ($status == 'SoftDelete') {
                $data = Invoice::onlyTrashed()
                ->orderBy('id')
                ->where('belong_to', null)
                ->whereBetween('due_date', [$from_date, $to_date])
                ->paginate(50);
            $titleOfTable = "Deleted Invoices";

        } else {
            $titleOfTable = $status . " Invoices";
            if ($status == "All") {
                   $data = Invoice::where('belong_to', null)
                    ->orderBy('id')
                    ->whereBetween('due_date', [$from_date, $to_date])
                    ->paginate(50);
            } else {
                if ($status == "Paid") {
                    $stat = 1;
                    $data = Invoice::where([['status', $stat], ["belong_to", null]])
                        ->orderBy('id')
                        ->whereBetween('due_date', [$from_date, $to_date])
                        ->paginate(50);
                } elseif ($status == "Unpaid") {
                    $stat = 0;
                    $data = Invoice::where([['status', $stat], ["belong_to", null]])
                        ->orderBy('id')
                        ->whereBetween('due_date', [$from_date, $to_date])
                        ->paginate(50);
                }else{
//                    return "$from_date";
             $data = Invoice::where("belong_to", null)
                        ->orderBy('id')
                         ->whereBetween('due_date', [$from_date, $to_date])
                        ->paginate(50);
                }

            }
        }
        $Paid=0;
        $Unpaid=0;
        $all=0;
        foreach ($data as $item) {
        if ($item->status == '0' )
            $Unpaid += 1;
        elseif ($item->status == '1') {
            $Paid += 1;
        }
    }
           $all =  $Paid +$Unpaid;
        $SoftDelete=0;
        $data2 = Invoice::onlyTrashed()
            ->orderBy('id')
            ->where('belong_to', null)
            ->whereBetween('due_date', [$from_date, $to_date])
            ->paginate(50);

        foreach ($data2 as $ite){
            $SoftDelete++;
        }
        return view('management.views.' . $this->resource['view'] . '.index', compact('data','all','SoftDelete','Unpaid','Paid','status','filter', 'titleOfTable', 'resource'));
        // return view('management.views.salaries.index');
    }
    public function export_transaction()
    {
        return Excel::download(new InvoicesExport(), 'Invoices.xlsx');
    }

    public function invoiceDownload($id)
    {
        $invoice = Invoice::find($id);
        $data = [
            'data' => $invoice,
        ];
        $pdf = Pdf::loadView('management.views.pdfs.invoices', $data);
        return $pdf->download('invoice.pdf');
    }


    public function show($invoice_id)
    {
        $data = Invoice::with('manual_invoices')->findOrFail($invoice_id);
        $student = Student::find($data->parent_id);
        if ($data->group_id) {
            $course_id = $data->group_id;
            $member_courses = Group::where('id', $course_id)->get();
        } else if (isset($data->member_course_id)) {
            $member_courses = MemberCourse::whereIn('id', $data->member_course_id)->get();
        } else {
            $member_courses = [];
        }
        $resource = $this->resource;
        $titleOfTable = $resource['title'];
        return view('management.views.' . $this->resource['view'] . '.show', compact(
            'data',
            'student',
            'titleOfTable',
            'resource',
            'member_courses'
        ));
    }

    // public function create()
    // {
    //     $resource = $this->resource;
    //     $resource['action'] = 'Create Invoice';
    //     $students = Student::where('status','Active')->get();
    //     // $member_courses = MemberCourse::all();
    //     $todayDate = Carbon::now()->format('Y-m-d');
    //     $currency = null;
    //     return view('management.views.'.$this->resource['view'].'.createFree',compact('resource','students','todayDate','currency'));
    // }


    public function createParentInvoice($student_id)
    {
        $student = Student::find($student_id);
        $resource = $this->resource;
        $resource['action'] = 'Create Invoice';
        $member_courses = MemberCourse::where([['parent_id', $student_id], ['has_invoice', '0']])->get();
        $todayDate = Carbon::now()->format('Y-m-d');
        return view('management.views.' . $this->resource['view'] . '.create', compact('resource', 'member_courses', 'todayDate', 'student'));
    }


    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'serial' => 'required',
            'due_date' => 'required',
            'parent_id' => 'required|numeric',
            'member_course_id' => 'nullable',
            'price' => 'nullable',
            'note' => 'nullable|string',
            'fees' => 'nullable|numeric|min:0',
            'additional' => 'nullable|numeric|min:0',
            'paymentMethod' => 'required|numeric',
            'custom_invoices' => 'nullable',
        ]);

        $parent = Student::find($request->parent_id);
        $currency = $parent->currency;
        try {
            DB::beginTransaction();

            $collective_invoice = new Invoice();
            $collective_invoice->serial = $request->serial;
            $collective_invoice->belong_to = null;
            $collective_invoice->price = round($request->price, 1);
            $collective_invoice->currency = $currency;
            $collective_invoice->status = 0;

            $collective_invoice->fees = round($request->fees, 1) / 100 ?? 0;
            $collective_invoice->discount = round($request->discount, 1) / 100 ?? 0;
            $collective_invoice->additional = round($request->additional, 1) ?? 0;

            $collective_invoice->due_date = $request->due_date;
            $collective_invoice->parent_id = $request->parent_id;
            $collective_invoice->note = $request->note;
            $collective_invoice->gateway = $request->paymentMethod;
            $collective_invoice->member_course_id = $request->member_course_id;
            $collective_invoice->save();

            if ($request->has('member_course_id') && !is_null($request->member_course_id)) {
                MemberCourse::whereIn('id', $request->member_course_id)->update([
                    "has_invoice" => $collective_invoice->id,
                ]);
            }
            if ($request->custom_invoices) {
                foreach ($request->custom_invoices as $index => $custom_invoice) {
                    $invoice = new Invoice();
                    $invoice->serial = null;
                    $invoice->belong_to = $request->serial;
                    $invoice->price = $custom_invoice["price"];
                    $invoice->currency = $currency;
                    $invoice->status = 0;

                    $invoice->fees = round($custom_invoice["fee"], 1) / 100 ?? 0;
                    $invoice->discount = round($custom_invoice["discount"], 1) / 100 ?? 0;
                    $invoice->additional = $custom_invoice["additional"] ?? 0;

                    $invoice->due_date = $request->due_date;
                    $invoice->parent_id = $request->parent_id;
                    $invoice->gateway = $request->paymentMethod;
                    $invoice->note = $request->note;
                    $invoice->member_course_id = $custom_invoice["item"];
                    $invoice->save();
                }
            }


            if ($request->has('sendMessage') and $request->sendMessage == '1') {
                $this->sendInvoiceNotificationByAllMethods($request->parent_id, $collective_invoice->id, null, $request->paymentMethod);
            }

            DB::commit();

            session()->flash('success', 'Store Payment Successfully');
            return redirect()->route($this->resource['route'] . '.index');
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Something is wrong try again');
            return redirect()->back();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'parent_id' => 'required|numeric',
            'member_course_id' => 'nullable',
            'price' => 'required',
            'note' => 'nullable|string',
            'fees' => 'required|numeric|min:0',
            'additional' => 'required|numeric|min:0',
            'paymentMethod' => 'required|numeric',
            'custom_invoices' => 'nullable',
        ]);

        $parent = Student::find($request->parent_id);
        $currency = $parent->currency;
        try {
            DB::beginTransaction();

            $invoice = Invoice::find($id);
            $invoice->update([
                "price" => $request->price,
                "currency" => $currency,
                "fees" => round($request->fees, 1) / 100 ?? 0,
                "additional" => round($request->additional, 1),
                "due_date" => $request->due_date,
                "parent_id" => $request->parent_id,
                "discount" => $request->discount,
                "gateway" => $request->paymentMethod,
                "note" => $request->note,
                "member_course_id" => $request->member_course_id,
            ]);

            if ($request->custom_invoices) {
                $invoice->manual_invoices()->forceDelete();
                foreach ($request->custom_invoices as $custom_invoice) {
                    $invoice_instance = new Invoice();
                    $invoice_instance->belong_to = $invoice->serial;
                    $invoice_instance->currency = $currency;
                    $invoice_instance->member_course_id = $custom_invoice["item"];
                    $invoice_instance->price = round($custom_invoice["price"], 1) ?? 0;
                    $invoice_instance->fees = round($custom_invoice["fee"], 1) / 100;
                    $invoice_instance->additional = round($custom_invoice["additional"], 1) ?? 0;
                    $invoice_instance->discount = round($custom_invoice["discount"], 1) / 100;
                    $invoice_instance->due_date = $request->due_date;
                    $invoice_instance->gateway = $request->paymentMethod;
                    $invoice_instance->status = 0;
                    $invoice_instance->parent_id = $parent->id;
                    $invoice_instance->save();
                }
            }


            if ($request->has('sendMessage') and $request->sendMessage == '1') {
                $this->sendInvoiceNotificationByAllMethods($request->parent_id, $id, null, $request->paymentMethod);
            }

            DB::commit();

            session()->flash('success', 'Edit invoice Successfully');
            return redirect()->route($this->resource['route'] . '.show', $id);

        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', $e->getMessage());
//            session()->flash('danger', 'Something is wrong try again');
            return redirect()->back();
        }
    }

    public
    function edit($id)
    {
        $resource['action'] = 'Edit payment';
        $item = Invoice::with('manual_invoices')->findOrFail($id);
        $additional = $item->additional;
        $fees = $item->fees;
        $discount = $item->discount;
        $student = Student::find($item->parent_id);
        $resource = $this->resource;
        $resource['action'] = 'Edit Invoice';
        if ($item->group_id) {
            $member_courses = Group::where('id', $item->group_id)->get();
        } else if (is_array($item->member_course_id)) {
            $member_courses = MemberCourse::whereIn('id', $item->member_course_id)->get();
        } else {
            $member_courses = [];
        }
        $todayDate = Carbon::now()->format('Y-m-d');
        return view('management.views.' . $this->resource['view'] . '.edit', compact('item', 'resource', 'member_courses', 'todayDate', 'student', 'fees', 'additional', 'discount'));
    }

    public
    function resend(Request $request)
    {
        $invoice = Invoice::with('parent')->find($request->id);
        $parent_id = $invoice->parent->id;
        $dat = $this->sendInvoiceNotificationByAllMethods($parent_id, $request->id, null, $invoice->paymentMethod);
        // if ($dat) {
        return response()->json([
            'msg' => 'Send Successfully',
            'status' => 1
        ]);
        // } else {
        //     return response()->json([
        //         'msg' => 'Something wrong, try again later',
        //         'status' => 0
        //     ]);
        // }
    }


    public
    function changeStatus(Request $request, $id)
    {
        $invoice = Invoice::findOrfail($id);
        $invoice->update(['status' => 1]);
        session()->flash('success', 'Update Invoice Status Successfully');
        return redirect()->back();
    }

    public
    function restore(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $invoice = Invoice::withTrashed()->find($id)->restore();

            DB::commit();
            session()->flash('success', "Restore successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Something wrong try again later');
            return redirect()->back();
        }
    }

    public
    function destroy($id)
    {
        try {

            DB::beginTransaction();

            $payment = Invoice::withTrashed()->with('manual_invoices')->findOrfail($id);
            if (is_array($payment->member_course_id)) {
                MemberCourse::whereIn('id', $payment->member_course_id)->update(['has_invoice' => '0']);
            } else {
                MemberCourse::whereIn('id', [$payment->member_course_id])->update(['has_invoice' => '0']);
            }

            if (is_null($payment->deleted_at)) {
                $payment->delete();
            } else {
                $payment->forceDelete();
                Invoice::where('belong_to', $payment->serial)->forceDelete();
            }

            DB::commit();
            session()->flash('success', 'Delete Payment Successful');
            return redirect()->back();
        } catch (Exception $e) {

            DB::rollBack();
            session()->flash('danger', 'Something wrong try again later');
            return redirect()->back();
        }
    }
}
