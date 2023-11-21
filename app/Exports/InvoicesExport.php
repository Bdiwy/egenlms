<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\MemberCourse;
use App\Models\Payment_mode;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvoicesExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {

        $data = Invoice::orderBy('id', 'DESC')->get();
        $new = [];
        $count = 1;
        foreach ($data as $item) {


            $courses = MemberCourse::select('id', 'serial')
                ->whereIn('id', $item->member_course_id)
                ->get();
            foreach ($courses as $course) {
                $serialCourrse = $course->serial . ',';
            }

            if ($item->status == 0) {
                $stat =  'Not Paid';
            } elseif ($item->status == 1) {
                $stat = 'Paid';
            }
            $persinta = $item->price * ($item->fees / 100) . ' ( ' . $item->fees . ' )';
            $ffr = $item->price * ($item->fees / 100);
            $total = $item->price + $ffr + $item->additional . ' ' . $item->currency;
            array_push($new, [
                'id' => $count++,
                'created_at' => Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A'),
                'serial' => $item->serial,
                'Due_Date' => $item->due_date,
                'Parent' => $item->parent ? $item->parent->first_name . ' ' . $item->parent->last_name : ' -- ',
                'Courses' => $serialCourrse,

                'Cost' => $item->price,
                "fees" =>  $persinta,
                "Additional" => $item->additional,
                "Total" => $total,

                'status' => $stat,
            ]);
        }

        return collect($new);
    }
    public function headingRow(): int
    {
        return 11;
    }
    public function headings(): array
    {
        return [
            '#',
            'Create Date',
            'Serial',
            'Due Date',
            'Parent name',
            'Courses',
            'Cost',
            'Fees',
            'Additional Fess',
            'Total',
            'Status',
            // Add more headings as needed
        ];
    }
}
