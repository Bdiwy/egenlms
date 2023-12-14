<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\fmcToken;
use App\Mail\InvoiceEmail;
use Carbon\CarbonTimeZone;
use App\Models\UserNotifay;
use App\Models\UserSetting;
use App\Models\MemberCourse;
use App\Models\SystemNotify;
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

    public function index()
    {
        $data = Invoice::orderBy('id','DESC')->paginate(100);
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
        $data = Invoice::find($invoice_id);
        $student = Student::find($data->parent_id);
         $data->member_course_id ;
        $member_courses = MemberCourse::whereIn('id',$data->member_course_id)->get();
        $resource = $this->resource;
        $titleOfTable =  $resource['title'];
        return view('management.views.' . $this->resource['view'] . '.show', compact('data','student',
         'titleOfTable', 'resource','member_courses'));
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
        $member_courses = MemberCourse::where([['parent_id',$student_id],['has_invoice','0']])->get();
        $todayDate = Carbon::now()->format('Y-m-d');
        return view('management.views.'.$this->resource['view'].'.create',compact('resource','member_courses','todayDate','student'));
    }


    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'serial' => 'required',
            'due_date' => 'required',
            'parent_id' => 'required|numeric',
            'member_course_id' => 'required',
            'price' => 'required',
            'note' => 'nullable|string',
            'fees'      => 'required|numeric|min:0',
            'additional'        => 'required|numeric|min:0',
            'paymentMethod'        => 'required|numeric',

        ]);
        

        $parent = Student::find($request->parent_id);
        $currency= $parent->currency;
        
        DB::beginTransaction();

        $invoice = new Invoice();
        $invoice->serial = $request->serial;
        $invoice->price = $request->price;
        $invoice->currency = $currency ;
        $invoice->status = 0;

        $invoice->fees = $request->fees;
        $invoice->additional = $request->additional;

        $invoice->due_date = $request->due_date ;
        $invoice->getway = $request->paymentMethod ;
        $invoice->parent_id = $request->parent_id ;
        $invoice->note = $request->note ;
        $invoice->member_course_id = $request->member_course_id ;
        $invoice->save();

        // foreach ($request->member_course_id as $courr){
        MemberCourse::whereIn('id',$request->member_course_id)->update(['has_invoice'=>$invoice->id]);
        // }

        if ($request->has('sendMessage') and $request->sendMessage =='1') 
        {
            $sendToGroup = $parent->group_id;
            $parentEmail = $parent->email;
            $parentName = $parent->first_name.' '.$parent->last_name;
            $persinta =  $request->price * ($request->fees / 100);
            $feesR = !is_null($request->fees) ? "*Fees:* ($request->fees %) $persinta $currency\n" : "";
            $additional = !is_null($request->additional)? "*Additional Fees:* $request->additional $currency\n":"";
            $message = "*Monthly Payment Request*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $request->price $currency\n$feesR"."$additional"."*Total:* ".$request->price+$request->fees+$request->additional. " $currency\n*Due Date:* ".date('jS F, Y',strtotime($request->due_date))."\n\nKindly pay your invoice by clicking on the link below.\n".route('student.pay_invoices',base64_encode($invoice->serial))."\n\n".system_details()->company_name." Support team";

            $emailData = [
                "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
                "parent_name" => $parent->first_name.' '.$parent->last_name,
                "persinta" =>  $request->price * ($request->fees / 100),
                "price" => $request->price." ".$currency,
                "feesR" => !is_null($request->fees) ? "($request->fees %) $persinta $currency\n" : "",
                "additional" => !is_null($request->additional)? "$request->additional $currency\n":"",
                "total" => $request->price+$request->fees+$request->additional. " ".$currency,
                "dueDate" => date('jS F, Y',strtotime($request->due_date))
            ];

            $invoice = SystemNotify::select('invoice', 'appnotifiy')->first();
            if ($invoice->appnotifiy == '1') {
                // is push notification
                # 1=>student {||} 2=>teacher
                $fcmToken = fmcToken::select('token')->where([['user_id', $request->parent_id],['user_type','1']])->first();
                if (!is_null($fcmToken)) {
                    $this->sendNotification("Invoice", "Unpaid Invoice", [$fcmToken->token]);
                }
                UserNotifay::create([
                    "user_id" => $request->parent_id ,
                    "user_type" => 1 ,
                    "type" => 1,
                    "seen" => "0",
                    "text" => route('student.pay_invoices', base64_encode($invoice->serial)),	
                ]);
            }

            if ($invoice->invoice == '1') {
                // as parent profile 
                $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'],['user_id', $request->parent_id]])->get();
                foreach ($settingsOFUser as $userSetting) {
                    if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value =='1' ) {
                        // parent want invoice to whatsapp
                        $datainvoice =  $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

                        if ($datainvoice === '505') {
                            session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try again');
                            return redirect()->back();
                        }

                        if ($datainvoice === '404') {
                            $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                        } 
                    }

                    if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                        // parent want invoice to email
                        Mail:: to($parentEmail)->send(new InvoiceEmail($emailData));

                    }
                }

            } elseif ($invoice->invoice == '2') {
                // system chat
            } elseif ($invoice->invoice == '3') {
                // whatsapp
                $datainvoice =  $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

                if ($datainvoice === '505') {
                    session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try again');
                    return redirect()->back();
                }

                if ($datainvoice === '404') {
                    $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                } 
            } elseif ($invoice->invoice == '4') {
                // email
                Mail::to($parentEmail)->send(new InvoiceEmail($emailData));

            }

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
        
        $resource['action'] = 'Edit payment';
        $item = Invoice::findOrFail($id);
        $student = Student::find($item->parent_id);
        $resource = $this->resource;
        $resource['action'] = 'Edit Invoice';
        // $member_courses = MemberCourse::where([['parent_id', $$item->parent_id], ['has_invoice', '0']])->get();
        $member_courses = MemberCourse::whereIn('id',$item->member_course_id)->get();
        $todayDate = Carbon::now()->format('Y-m-d');
        return view('management.views.' . $this->resource['view'] . '.edit', compact('item','resource', 'member_courses', 'todayDate', 'student'));
    }


    public function update(Request $request,$id)
    {
        // return $request;
        $request->validate([
            // 'serial' => 'required',
            // 'due_date' => 'required',
            'parent_id' => 'required|numeric',
            'member_course_id' => 'required',
            'price' => 'required',
            'note' => 'nullable|string',
            'fees'      => 'required|numeric|min:0',
            'additional'        => 'required|numeric|min:0',
            'paymentMethod'        => 'required|numeric',

        ]);


        $parent = Student::find($request->parent_id);
        $currency = $parent->currency;

        DB::beginTransaction();

        $invoice = Invoice::find($id);
        $invoice->update([
            "price" => $request->price,
            "currency" => $currency,
            "fees" => $request->fees,
            "additional" => $request->additional,
            "due_date" => $request->due_date,
            "getway" => $request->paymentMethod,
            "parent_id" => $request->parent_id,
            "note" => $request->note,
            "member_course_id" => $request->member_course_id,
        ]);
        


        if ($request->has('sendMessage') and $request->sendMessage == '1') {
            $sendToGroup = $parent->group_id;
            
            $parentName = $parent->first_name . ' ' . $parent->last_name;
            $persinta =  $request->price * ($request->fees / 100);
            $feesR = !is_null($request->fees) ? "*Fees:* ($request->fees %) $persinta $currency\n" : "";
            $additional = !is_null($request->additional) ? "*Additional Fees:* $request->additional $currency\n" : "";
            $message = "*Monthly Payment Request*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $request->price $currency\n$feesR" . "$additional" . "*Total:* " . $request->price + $request->fees + $request->additional . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($request->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . route('student.pay_invoices', base64_encode($invoice->serial)) . "\n\n" . system_details()->company_name . " Support team";
            $parentEmail = $parent->email;
            $emailData = [
            "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
            "parent_name" => $parent->first_name.' '.$parent->last_name,
            "persinta" => $request->price * ($request->fees / 100),
            "price" => $request->price." ".$currency,
            "feesR" => !is_null($request->fees) ? "($request->fees %) $persinta $currency\n" : "",
            "additional" => !is_null($request->additional)? "$request->additional $currency\n":"",
            "total" => $request->price+$request->fees+$request->additional. " ".$currency,
            "dueDate" => date('jS F, Y',strtotime($request->due_date))
            ];

            $invoicey = SystemNotify::select('invoice', 'appnotifiy')->first();
            if ($invoicey->appnotifiy == '1') {
            // is push notification
            # 1=>student {||} 2=>teacher
            $fcmToken = fmcToken::select('token')->where([['user_id', $request->parent_id],['user_type','1']])->first();
            if (!is_null($fcmToken)) {
            $this->sendNotification("Invoice", "Unpaid Invoice", [$fcmToken->token]);
            }
            UserNotifay::create([
            "user_id" => $request->parent_id ,
            "user_type" => 1 ,
            "type" => 1,
            "seen" => "0",
            "text" => route('student.pay_invoices', base64_encode($invoice->serial)),
            ]);
            }

            if ($invoicey->invoice == '1') {
            // as parent profile
            $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'],['user_id',
            $request->parent_id]])->get();
            foreach ($settingsOFUser as $userSetting) {
            if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value =='1' ) {
            // parent want invoice to whatsapp
            $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

            if ($datainvoice === '505') {
            session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try
            again');
            return redirect()->back();
            }

            if ($datainvoice === '404') {
            $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
            }
            }

            if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
            // parent want invoice to email
            Mail:: to($parentEmail)->send(new InvoiceEmail($emailData));

            }
            }

            } elseif ($invoicey->invoice == '2') {
            // system chat
            } elseif ($invoicey->invoice == '3') {
            // whatsapp
            $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

            if ($datainvoice === '505') {
            session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try
            again');
            return redirect()->back();
            }

            if ($datainvoice === '404') {
            $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
            }
            } elseif ($invoicey->invoice == '4') {
            // email
            Mail::to($parentEmail)->send(new InvoiceEmail($emailData));

            }


            // if ($datainvoice[])
        }

        DB::commit();

        session()->flash('success', 'Edit invoice Successfully');
        return redirect()->route($this->resource['route'] . '.index');

        DB::rollBack();
        session()->flash('danger', 'Something is wrong try again');
        return redirect()->back();


    }

    public function resend (Request $request)
    {
        $invoice = Invoice::with('parent')->find($request->id);

        $sendToGroup = $invoice->parent->group_id;
        $parentEmail = $invoice->parent->email;
        $currency = $invoice->parent->currency;
        $parentName = $invoice->parent->first_name . ' ' . $invoice->parent->last_name;
        $persinta =  $invoice->price * ($invoice->fees / 100);

        $feesR = !is_null($invoice->fees) ? "*Fees:* ($invoice->fees %) $persinta $currency\n" : "";
        $additional = !is_null($invoice->additional) ? "*Additional Fees:* $invoice->additional $currency\n" : "";
        $message = "*Monthly Payment Request*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment Link*\n\n*Billing Details:*\n\n*Amount:* $invoice->price $currency\n$feesR" . "$additional" . "*Total:* " . $invoice->price + $invoice->fees + $invoice->additional . " $currency\n*Due Date:* " . date('jS F, Y', strtotime($invoice->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" . route('student.pay_invoices', base64_encode($invoice->serial)) . "\n\n" . system_details()->company_name . " Support team";
$emailData = [
"link" => route('student.pay_invoices', base64_encode($invoice->serial)),
"parent_name" => $parentName,
"persinta" => $invoice->price * ($invoice->fees / 100),
"price" => $invoice->price." ".$currency,
"feesR" => !is_null($invoice->fees) ? "($invoice->fees %) $persinta $currency\n" : "",
"additional" => !is_null($invoice->additional)? "$invoice->additional $currency\n":"",
"total" => $invoice->price+$invoice->fees+$invoice->additional. " ".$currency,
"dueDate" => date('jS F, Y',strtotime($invoice->due_date))
];

$invoicedb = SystemNotify::select('invoice', 'appnotifiy')->first();
if ($invoicedb->appnotifiy == '1') {
// is push notification
# 1=>student {||} 2=>teacher
$fcmToken = fmcToken::select('token')->where([['user_id', $invoice->parent->id],['user_type','1']])->first();
if (!is_null($fcmToken)) {
$this->sendNotification("Invoice", "Unpaid Invoice", [$fcmToken->token]);
}
UserNotifay::create([
"user_id" => $invoice->parent->id,
"user_type" => 1 ,
"type" => 1,
"seen" => "0",
"text" => route('student.pay_invoices', base64_encode($invoice->serial)),
]);
}

if ($invoicedb->invoice == '1') {
// as parent profile
$settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'],['user_id', $request->parent_id]])->get();
foreach ($settingsOFUser as $userSetting) {
if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value =='1' ) {
// parent want invoice to whatsapp
$datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

if ($datainvoice === '505') {
session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try again');
return redirect()->back();
}

if ($datainvoice === '404') {
$this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
}
}

if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
// parent want invoice to email
Mail:: to($parentEmail)->send(new InvoiceEmail($emailData));

}
}

} elseif ($invoicedb->invoice == '2') {
// system chat
} elseif ($invoicedb->invoice == '3') {
// whatsapp
$datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

if ($datainvoice === '505') {
session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try again');
return redirect()->back();
}

if ($datainvoice === '404') {
$this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
}
} elseif ($invoicedb->invoice == '4') {
// email
Mail::to($parentEmail)->send(new InvoiceEmail($emailData));

}

        
            return response()->json([
                'msg' => 'Send Successfully',
                'status' => 1
            ]);
        
        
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


        $payment->delete();



        DB::commit();
        session()->flash('success','Delete Payment Successfule');
        return redirect()->back();

        DB::rollBack();
        session()->flash('danger', 'Something wrong try again later');
        return redirect()->back();
    }
}
