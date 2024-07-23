<?php
namespace App\Exports;

use App\Models\MemberCourse;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class CourseExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $data = MemberCourse::orderBy('id')->with('parent', 'teacher', 'course', 'family_member')->get();
        $new = [];
        $count = 1;
        $status = "";

        foreach ($data as $item) {
            if ($item->status == 1) {
                $status = "Active";
            } elseif ($item->status == 2) {
                $status = "Active&&unpaid";
            } elseif ($item->status == 0) {
                $status = "InActive";
            } elseif ($item->status == 5) {
                $status = "Completed";
            }

            $new[] = [
                'id' => $count++,
                'created_at' => Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A'),
                'Course Name' => ucwords($item->course->name),
                'Parent' => $item->parent->first_name . ' ' . $item->parent->last_name,
                'Teacher' => $item->teacher->first_name . ' ' . $item->teacher->last_name,
                'TOTAL HOURS' => $item->total_hours,
                'Invoices' => $item->has_invoice,
                'PRICE' => $item->price,
                'Course status' => $status,
            ];
        }

        return collect($new);
    }

    public function headings(): array
    {
        return [
            '#',
            'Join Date',
            "Course Name",
            "Parent",
            "Teacher",
            "TOTAL HOURS",
            "Invoices",
            "PRICE",
            "Course status",
            // Add more headings as needed
        ];
    }
}
