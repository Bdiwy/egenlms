<?php

namespace App\Traits;

use stdClass;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Property;
use App\Models\OfferDetail;
use App\Models\CurrencyType;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Http\Controllers\Controller;
use App\Models\MemberCourse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use function PHPUnit\Framework\isEmpty;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

trait CheckInvoice
{


public function createInvoice($parent_id ,$price, $family_member_id=null , $course_id=null , $member_course_id=null){
    // chech for invoice payment type
    $parent = Student::find($parent_id);
    $invoice_payment_type= $parent->invoice_payment_type;
    if($family_member_id!=null && $parent->invoice_payment_type==1 ){
        $student = FamilyMembers::find($family_member_id);
    }else{

    }
    // if invoice_payment_type==0 then it's a compined invoice else
    if($parent->invoice_payment_type==0){
        $exist_invoice = Invoice::where('student_id',$parent_id)->latest()->first();
        if($exist_invoice){

            $exist_invoice->price = $exist_invoice->price + $price;
            $exist_invoice->currency = $parent->currency;
            $exist_invoice->save();
        }else{
            $invoice = new Invoice();
            $invoice->student_id = $parent_id;
            $invoice->type = $invoice_payment_type;
            $invoice->price = $price;
            $invoice->currency = $parent->currency;
            $invoice->status = 0;
            $invoice->save();
        }
    }else{

        if($family_member_id==null ){
            $error = array('family_member_id' => ['family_member_id is required']);
            return response()->json(["message" => 'The given data was invalid', "errors" => $error], '422');
        }else{

        }

        $invoice = new Invoice();
        $invoice->student_id = $parent_id;
        $invoice->family_member_id = $family_member_id;
        $invoice->member_course_id = $member_course_id;
        $invoice->type = $invoice_payment_type;
        $invoice->price = $price;
        $invoice->currency = $parent->currency;
        $invoice->status = 0;
        $invoice->save();
    }

    if($member_course_id!=null){
        $member_course = MemberCourse::find($member_course_id);
        $member_course->has_invoice = 1;
        $member_course->save();
    }
    

    return response()->json(["message" => 'success'], '200');
    // chech if there is an exsit invoice
}



public function checkInvoice($parent_id ,$price, $family_member_id=null , $course_id=null , $member_course_id=null){
    // chech for invoice payment type
    $parent = Student::find($parent_id);
    $invoice_payment_type= $parent->invoice_payment_type;
    if($family_member_id!=null && $parent->invoice_payment_type==1 ){
        $student = FamilyMembers::find($family_member_id);
    }else{

    }
    // if invoice_payment_type==0 then it's a compined invoice else
    if($parent->invoice_payment_type==0){
        $exist_invoice = Invoice::where('student_id',$parent_id)->latest()->first();
        if($exist_invoice){

            $exist_invoice->price = $exist_invoice->price + $price;
            $exist_invoice->currency = $parent->currency;
            $exist_invoice->save();
        }else{
            $invoice = new Invoice();
            $invoice->student_id = $parent_id;
            $invoice->type = $invoice_payment_type;
            $invoice->price = $price;
            $invoice->currency = $parent->currency;
            $invoice->status = 0;
            $invoice->save();
        }
    }else{

        if($family_member_id==null ){
            $error = array('family_member_id' => ['family_member_id is required']);
            return response()->json(["message" => 'The given data was invalid', "errors" => $error], '422');
        }else{

        }

        $invoice = new Invoice();
        $invoice->student_id = $parent_id;
        $invoice->family_member_id = $family_member_id;
        $invoice->member_course_id = $member_course_id;
        $invoice->type = $invoice_payment_type;
        $invoice->price = $price;
        $invoice->currency = $parent->currency;
        $invoice->status = 0;
        $invoice->save();
    }


    if($member_course_id!=null){
        $member_course = MemberCourse::find($member_course_id);
        $member_course->has_invoice = 1;
        $member_course->save();
    }


    return response()->json(["message" => 'success'], '200');
    // chech if there is an exsit invoice
}





}
