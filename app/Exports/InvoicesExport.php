<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\MemberCourse;
use App\Models\Payment_mode;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvoicesExport implements FromCollection, WithHeadings
{
    /**
     * @return Collection
     */
    public function collection()
    {

        $data = Invoice::with(['parent' => function ($query) {
            $query->select('id', 'course_type', 'first_name', 'last_name');
        }])->orderBy('id', 'DESC')->get();
        $new = [];
        $count = 1;
        foreach ($data as $item) {
            if (is_null($item->serial)) {
                $serialCourse = "--";
            } else {
                if ($item->member_course_id) {
                    $courses = MemberCourse::select('id', 'serial')
                        ->whereIn('id', $item->member_course_id)
                        ->get();
                    $serialCourse = '';
                    foreach ($courses as $key => $course) {
                        $serialCourse .= $course->serial;

                        // Check if it's not the last element
                        if ($key < count($courses) - 1) {
                            $serialCourse .= ',';
                        }
                    }
                }
            }

            if ($item->status == 0) {
                $stat = 'Not Paid';
            } elseif ($item->status == 1) {
                $stat = 'Paid';
            }
            $persinta = $item->price * $item->fees . ' ' . $item->currency . ' ( ' . $item->fees * 100 . '% )';
            $discount = $item->price * $item->discount . ' ' . $item->currency . ' ( ' . $item->discount * 100 . '% )';
            $total = $item->price * (1 + $item->fees) * (1 - $item->discount) + $item->additional . ' ' . $item->currency;
            $new[] = [
                'id' => $count++,
                'Serial' => $item->serial ?? $item->belong_to,
                'Parent' => $item->parent ? $item->parent->first_name . ' ' . $item->parent->last_name : ' -- ',
                'Courses' => $serialCourse,

                'Cost' => $item->price . ' ' . $item->currency,
                "Fees" => $persinta,
                "Additional" => $item->additional . ' ' . $item->currency,
                "Discount" => $discount,
                "Total" => $total,

                'Status' => $stat,
                'Due_Date' => $item->due_date,
                'Created At' => Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A'),
            ];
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
            'Serial',
            'Parent name',
            'Courses',
            'Cost',
            'Fees',
            'Additional Fees',
            'Discount',
            'Total',
            'Status',
            'Due Date',
            'Create Date',
            // Add more headings as needed
        ];
    }
}
