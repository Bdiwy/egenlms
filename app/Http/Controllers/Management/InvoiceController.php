<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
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

    public function index()
    {
        $data = Invoice::orderBy('id','DESC')->paginate(50);
        $resource = $this->resource;
        $titleOfTable =  $resource['title'];
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    // ShowParentInvoice
    public function ShowParentInvoice($student_id)
    {
        $student = Student::find($student_id);
        $data = Invoice::where('student_id',$student->id)->orderBy('id','DESC')->paginate(50);
        $resource = $this->resource;
        $titleOfTable =  $resource['title'];
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function show($invoice_id)
    {
        $data = Invoice::find($invoice_id);
        $student = Student::find($data->parent_id);
         $data->member_course_id ;
        $member_courses = MemberCourse::whereIn('id',$data->member_course_id)->get();
        $resource = $this->resource;
        $titleOfTable =  $resource['title'];
        return view('management.views.' . $this->resource['view'] . '.show', compact('data','student',
         'titleOfTable', 'resource','member_courses'));
    }

    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Invoice';
        $students = Student::where('status','Active')->get();
        // $member_courses = MemberCourse::all();
        $todayDate = Carbon::now()->format('Y-m-d');
        $currency = null;
        return view('management.views.'.$this->resource['view'].'.createFree',compact('resource','students','todayDate','currency'));
    }


    public function createParentInvoice( $student_id)
    {

        $student = Student::find($student_id);
        $resource = $this->resource;
        $resource['action'] = 'Create Invoice';
        $students = null;
        $member_courses = MemberCourse::where([['parent_id',$student_id],['has_invoice','0']])->get();
        $todayDate = Carbon::now()->format('Y-m-d');
        $currency = $student->currency;
        return view('management.views.'.$this->resource['view'].'.create',compact('resource','students','member_courses','todayDate','currency','student'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'serial' => 'required',
            'due_date' => 'required',
            'parent_id' => 'required|numeric',
            'member_course_id' => 'required',
            'price' => 'required',
            'note' => 'nullable|string',

        ]);


        $parent = Student::find($request->parent_id);
        $currency= $parent->currency;
        $getway= $parent->payment_method;
        DB::beginTransaction();

        $invoice = new Invoice();
        $invoice->serial = $request->serial;
        $invoice->price = $request->price;
        $invoice->currency = $currency ;
        $invoice->status = 0;
        $invoice->due_date = $request->due_date ;
        $invoice->getway = $getway ;
        $invoice->parent_id = $request->parent_id ;
        $invoice->note = $request->note ;
        $invoice->member_course_id = $request->member_course_id ;
        $invoice->save();

        foreach ($request->member_course_id as $courr){
            MemberCourse::where('id', '=',"$courr")->update(['has_invoice'=>$invoice->id]);
        }
        DB::commit();

        session()->flash('success','Store Payment Successfully');
        return redirect()->route($this->resource['route'].'.index');

        DB::rollBack();
        session()->flash('danger','Something is wrong try again');
        return redirect()->back();

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit payment';
        $item = Invoice::findOrFail($id);
        $students = Student::where('status','Active')->get();
        $member_courses = MemberCourse::whereIn('id',$item->member_course_id)->get();
        $todayDate = Carbon::now()->format('Y-m-d');
        $currency = null;
        return view('management.views.'.$this->resource['view'].'.edit',compact('resource','item',
        'students','todayDate','currency','member_courses'));
    }


    public function update(Request $request,$id)
    {



        $request->validate([
            // 'serial' => 'required',
            // 'due_date' => 'required',
            // 'parent_id' => 'required|numeric',
            'member_course_id' => 'required',
            'price' => 'required',
            'note' => 'nullable|string',

        ]);


        $parent = Student::find($request->parent_id);
        $currency= $parent->currency;
        $getway= $parent->payment_method;
        DB::beginTransaction();

        $invoice = new Invoice();
        // $invoice->serial = $request->serial;
        $invoice->price = $request->price;
        // $invoice->currency = $currency ;
        // $invoice->status = 0;
        // $invoice->due_date = $request->due_date ;
        // $invoice->getway = $getway ;
        // $invoice->parent_id = $request->parent_id ;
        $invoice->note = $request->note ;
        $invoice->member_course_id = $request->member_course_id ;
        $invoice->save();

        foreach ($request->member_course_id as $courr){
            MemberCourse::where('id', '=',"$courr")->update(['has_invoice'=>$invoice->id]);
        }
        DB::commit();

        session()->flash('success','Update Payment Successfully');
        return redirect()->route($this->resource['route'].'.index');

        DB::rollBack();
        session()->flash('danger','Something is wrong try again');
        return redirect()->back();



        // $request->validate([
        //     'code' => 'required|numeric|min:100|unique:payment_modes,code,'.$id,
        //     'name' => 'required',
        // ]);

        // $payment = Invoice::find($id);
        // $payment->update($request->all());

        // session()->flash('success','Update Payment Successfully');
        // return redirect()->route($this->resource['route'].'.index');

    }

    public function resend ($id)
    {
        return "it will be resend";
    }


    public function changeStatus(Request $request,$id)
    {
        $invoice = Invoice::findOrfail($id);
        $invoice->update(['status'=>1]);
        session()->flash('success','Update Invoice Status Successfully');
        return redirect()->back();

    }
    public function destroy($id)
    {
        DB::beginTransaction();

        $payment = Invoice::findOrfail($id);
        if (is_array($payment->member_course_id)) {
            MemberCourse::whereIn('id',  $payment->member_course_id)->update(['has_invoice' => '0']);
        } else {
            MemberCourse::whereIn('id',  [$payment->member_course_id])->update(['has_invoice' => '0']);

        }
/*
        if (str_contains($payment->member_course_id, "[]")) {
            foreach ($payment->member_course_id as $courr) {
            }
        } else {
            MemberCourse::where('id', '=', "$payment->member_course_id")->update(['has_invoice' => '0']);
            // Substring not found in the string
            // Your code here
        }
        */

        $payment->delete();



        DB::commit();
        session()->flash('success','Delete Payment Successfule');
        return redirect()->back();

        DB::rollBack();
        session()->flash('danger', 'Something wrong try again later');
        return redirect()->back();
    }
}
