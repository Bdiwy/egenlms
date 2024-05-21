<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\passwordsUpdate;
use App\Models\Payment_mode;
use App\Models\Student;
use Carbon\CarbonTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    private $resources = 'payments';

    private $resource = [
        'route' => 'management.payments',
        'view' => "payments",
        'icon' => "user-secret",
        'title' => "Payments",
        'action' => "",
        'header' => "Payments"
    ];

    public function index()
    {
        $data = Payment_mode::with('payment_mode')->orderBy('id','DESC')->paginate(50);

        $resource = $this->resource;
        $titleOfTable =  $resource['title'];
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }


    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create payment';
        return view('management.views.'.$this->resources.'.create',compact('resource'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'key1' => 'required|string',
            'key2' => 'nullable|string',
            'name' => 'required',
            'payment_method' => 'required|numeric|min:1|max:3',
        ]);
        Payment_mode::create($request->all());
        session()->flash('success','Store Payment Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit payment';
        $item = Payment_mode::findOrFail($id);
        return view('management.views.'.$this->resources.'.edit',compact('resource','item'));
    }


    public function update(Request $request,$id)
    {
        $request->validate([
            // 'code' => 'required|numeric|min:100|unique:payment_modes,code,'.$id,
            'key1' => 'required|string',
            'key2' => 'nullable|string',
            'name' => 'required',
            'payment_method' => 'required|numeric|min:1|max:3',
        ]);

        $payment = Payment_mode::find($id);
        $payment->update($request->all());

        session()->flash('success','Update Payment Successfully');
        return redirect()->route($this->resource['route'].'.index');

    }
    public function destroy($id)
    {
        $payment = Payment_mode::findOrfail($id);
        $invoices = Invoice::where('gateway', $payment->name)->count();
        if ($invoices > 0) {
            session()->flash('danger', 'There are invoices in this method');
            return redirect()->route('management.payments.index');
        } else {

            $payment->delete();
            session()->flash('success','Delete Payment Successfully');
            return redirect()->route('management.payments.index');
        }
    }
}
