<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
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
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    // ShowParentInvoice
    public function ShowParentInvoice($student_id)
    {
        $student = Student::find($student_id);
        $data = Invoice::where('student_id',$student->id)->orderBy('id','DESC')->paginate(50);
        $resource = $this->resource;
        $titleOfTable =  $resource['title'];
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create Invoice';
        $students = Student::all();
        $member_courses = MemberCourse::all();
        $todayDate = Carbon::now()->format('Y-m-d');
        $currency = null;
        return view('management.views.'.$this->resources.'.create',compact('resource','students','member_courses','todayDate','currency'));
    }


    public function createParentInvoice( $student_id)
    {
        $student = Student::find($student_id);
        $resource = $this->resource;
        $resource['action'] = 'Create Invoice';
        $students = null;
        $member_courses = MemberCourse::where('parent_id',$student_id)->get();
        $todayDate = Carbon::now()->format('Y-m-d');
        $currency = $student->currency;
        return view('management.views.'.$this->resources.'.create',compact('resource','students','member_courses','todayDate','currency','student'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => 'required|numeric',
            'date' => 'required',
            'member_course_id' => 'required',
            'invoice_price' => 'required',

        ]);

        $parent = Student::find($request->parent_id);
        $invoice_payment_type= $parent->invoice_payment_type;

        $invoice = new Invoice();
        $invoice->student_id = $request->parent_id;
        $invoice->type = 2;
        $invoice->price = $request->invoice_price;
        $invoice->currency = $parent->currency;
        $invoice->status = 0;
        $invoice->save();
        session()->flash('success','Store Payment Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit payment';
        $item = Invoice::findOrFail($id);
        return view('management.views.'.$this->resources.'.edit',compact('resource','item'));
    }


    public function update(Request $request,$id)
    {
        $request->validate([
            'code' => 'required|numeric|min:100|unique:payment_modes,code,'.$id,
            'name' => 'required',
        ]);

        $payment = Invoice::find($id);
        $payment->update($request->all());

        session()->flash('success','Update Payment Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $payment = Invoice::findOrfail($id);
        $payment->delete();
        session()->flash('danger','Delete Payment Successfule');
        return redirect()->route('management.payments.index');
    }
}
