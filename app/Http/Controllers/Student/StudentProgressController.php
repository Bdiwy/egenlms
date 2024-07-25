<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\FamilyMembers;
use App\Models\StudentProgress;
use Illuminate\Http\Request;

class StudentProgressController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'family_member_id' => 'required|exists:family_members,id',
            'learning_progress' => 'required',
            'focus' => 'required',
            'homework_completion' => 'required',
            'punctuality' => 'required',
            'rescheduled_sessions' => 'required',
            'month' => 'required',
            'course_name' => 'required',
            'teacher_id' => 'required',
        ]);

        // Check if the report for the given month and family member exists
        $existMonthBefore = StudentProgress::where([
            ['family_member_id', $request->family_member_id],
            ['month', $request->month]
        ])->exists();

        // Get the student details
        $student = FamilyMembers::findOrFail($request->family_member_id);

        if ($existMonthBefore) {
            session()->flash('danger', "This report already exists for the given month.");
            return redirect()->back()->withInput();
        }
        // Create
        StudentProgress::create([
            'teacher_id'=>$request->teacher_id,
            'student_name' => $student->name,
            'age' => $student->age,
            'course_name' => $request->course_name,
            'month' => $request->month,
            'family_member_id' => $request->family_member_id,
            'achievements' => $request->achievements,
            'learning_progress' => $request->learning_progress,
            'focus' => $request->focus,
            'homework_completion' => $request->homework_completion,
            'punctuality' => $request->punctuality,
            'rescheduled_sessions' => $request->rescheduled_sessions,
            'additional_support' => $request->additional_support,
            'learning_objectives' => $request->learning_objectives,
        ]);

        return redirect()->back()->with('success', 'Student progress recorded successfully');
    }
}
