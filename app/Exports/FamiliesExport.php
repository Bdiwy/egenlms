<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\Payment_mode;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FamiliesExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {

        $data = Student::select('first_name','last_name','user_name','email','phone','alt_phone','age','gender','status', 'city','country','timezone','payment_method','currency','hour_rate','total_hour','group_name','created_at')->orderBy('first_name')->orderBy('last_name')->get();
        $new = [];
        $count = 1;
        foreach ($data as $item ) {
            $payment = Payment_mode::select('name')->find($item->payment_method);
            array_push($new,[
                'id' => $count++,
                'created_at' => Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A'),
                'Name' => $item->first_name .' '.$item->last_name,
                'user_name' => $item->user_name,
                'email' => $item->email,
                'phone' => $item->phone,
                'alt_phone' => $item->alt_phone,
                'age' => $item->age,
                'gender' => $item->gender,
                'status' => $item->status,
                'country' => full_address($item->city,$item->country),
                'timezone' => $item->timezone,
                'payment_method' => is_null($payment)?'--':$payment->name,
                'currency' => $item->currency,
                'hour_rate' => $item->hour_rate,
                'total_hour' => $item->total_hour,
                'group_name' => $item->group_name,
            ]);
        }

        return collect($new);
    }
    public function headingRow(): int
    {
        return 17;
    }
    public function headings(): array
    {
        return [
            '#',
            'Join Date',
            'Name',
            'User name',
            'Email',
            'Phone',
            'Alt phone',
            'Age',
            'Gender',
            'Status',
            'Country',
            'Timezone',
            'Payment method',
            'Currency',
            'Hour rate',
            'Total hour',
            'Whatsapp Group',
            // Add more headings as needed
        ];
    }
}
