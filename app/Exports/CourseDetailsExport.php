<?php
namespace App\Exports;

use App\Models\FamilyMembers;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CourseDetailsExport implements FromArray, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $formattedData = [];
        $counter = 1;
        foreach ($this->data as $item) {
            $familyMember = FamilyMembers::find($item['student_id']);

            // Safely access the name property
            $familyMemberName = $familyMember ? $familyMember->name : 'Session Group';
            $formattedData[] = [
                $counter++,
                $familyMemberName,
                $item['teacher']['first_name'] . ' ' . $item['teacher']['last_name'],
                optional($item['course_material'])['name'], // Example of accessing related data
                $item['admin_date'],
                $item['admin_time'],
                $item['student_date'],
                $item['student_time'],
                $item['teacher_time'],
                $item['teacher_date'],
                $item['duration'],
                $item['class_status'],
                // Add other fields as necessary

            ];
        }

        return $formattedData;
    }

    public function headings(): array
    {

        return [
            '#',
            'Student Name',
            'Teacher Name',
            'Course Details',
            'Admin Date',
            'Admin Time',
            'Student Date',
            'Student Time',
            'Teacher Date',
            'Teacher Time',
            'Duration',
            'Class Status',
            // Add other columns as necessary
        ];
    }
}
