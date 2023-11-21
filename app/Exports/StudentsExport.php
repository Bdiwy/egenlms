<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\FamilyMembers;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class StudentsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {

        $data = FamilyMembers::orderBy('id')->with('parent')->get();
        $new = [];
        $count = 1;
        foreach ($data as $item ) {
            
            array_push($new,[
                'id' => $count++,
                'created_at' => Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A'),
                'Name' => ucwords($item->name),
                'Parent' => $item->parent->first_name . ' ' . $item->parent->last_name,
                'Timezone' => $item->parent->timezone,
                'phone' => $item->parent->phone,
                'Whatsapp_Group' => $item->parent->group_id,
                'age' => $item->age,
                'gender' => $item->gender,
                'status' => $item->status,
            ]);
        }

        return collect($new);
    }
    public function headingRow(): int
    {
        return 10;
    }
    public function headings(): array
    {
        return [
            '#',
            'Join Date',
            "Name",
            "Parent",
            "Timezone",
            "phone",
            "Whatsapp Group",
            "Age",
            "Gender",
            "Status",
            // Add more headings as needed
        ];
    }
}
