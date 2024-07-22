<?php
namespace App\Exports;

use App\Models\MemberCourseDetails;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClassesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        return MemberCourseDetails::where('member_course_id', $this->userId)
            ->orderBy('id')
            ->with('parent', 'teacher')
            ->get();
    }

    public function map($item): array
    {
        $status = "";
        switch ($item->status) {
            case 1:
                $status = "Pending";
                break;
            case 2:
                $status = "Waiting";
                break;
            case 3:
                $status = "absent Teacher";
                break;
            case 4:
                $status = "absent student";
                break;
            case 5:
                $status = "cancel teacher";
                break;
            case 6:
                $status = "cancel student";
                break;
            case 7:
                $status = "admin cancel";
                break;
            case 8:
                $status = "Attend";
                break;
            case 9:
                $status = "Reschedule";
                break;
            case 10:
                $status = "Running";
                break;
        }

        return [
            $item->id,
            Carbon::parse($item->created_at)->format('D, d-m-Y g:i A'),
            $item->course_name, // Assuming you have a course name field, adjust if needed
            $item->parent->first_name . ' ' . $item->parent->last_name,
            $item->teacher->first_name . ' ' . $item->teacher->last_name,
            $item->duration,
            $item->summary,
            $item->homework,
            $item->note,
            $status,
        ];
    }

    public function headings(): array
    {
        return [
            '#',
            'Join Date',
            "Course Name",
            "Parent",
            'Teacher',
            "DURATION",
            "Summary",
            "Homework",
            "Note",
            "class Status",
            // Add more headings as needed
        ];
    }
}
