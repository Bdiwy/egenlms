<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Conflicts;
use App\Models\MemberCourse;
use App\Models\MemberCourseDetails;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ConflictContrller extends Controller
{
    public function index($status = 3)
    {
        if ($status == 3) {
            $conflicts = Conflicts::paginate(50);
            $titleOfTable = "All Conflicts Table";
        } else {
            $conflicts = Conflicts::with('conflicting_member_course', 'existing_member_course')->where('status', $status)->orderBy('id', 'ASC')->paginate(50);
            if ($status == 0) {
                $titleOfTable = "Unresolved Conflicts Table";
            } else if ($status == 1) {
                $titleOfTable = "Resolved Conflicts Table";
            } else if ($status == 2) {
                $titleOfTable = "Ingnored Conflicts Table";
            }
        }

        return view('management.views.conflicts.index', compact('conflicts', 'titleOfTable'));
    }

    public function resolve(Request $request)
    {
//        return $request;
        $request->validate([
            "conflict_id" => 'required|numeric|min:1',
            "conflicting_course_day" => 'required|numeric|min:0|max:6',
            "existing_course_day" => 'required|numeric|min:0|max:6',
            "conflicting_course_time" => 'required',
            "existing_course_time" => 'required'
        ]);

        $conflict = Conflicts::find($request->conflict_id);

        if ($request->conflicting_course_day == $request->existing_course_day) {
            if ($request->conflicting_course_time == $request->existing_course_time) {
                session()->flash('danger', "Please Provide A Different Time");
                return redirect()->back();
            }
            $conflicting_schedule = json_decode($conflict->conflicting_member_course->schedule, true);
            $change_detected = true;
            foreach ($conflicting_schedule as $schedule_day) {
                if (day_code($schedule_day['value']) == $conflict->day) {
                    $duration = $schedule_day['duration'];
                }
                if (day_code($schedule_day['value']) == $request->conflicting_course_day and $schedule_day['time'] == $request->conflicting_course_time) {
                    $change_detected = false;
                }
            }
            if ($change_detected) {
                $conflicting_result = checkTeacherAvailabilityByDay($conflict->conflicting_member_course->teacher_id, $request->conflicting_course_time, $duration, $conflict->conflicting_member_course->student_id, $request->conflicting_course_day);

                if (!$conflicting_result[0]) {
                    session()->flash('danger', $conflicting_result[1]);
                    return redirect()->back();
                }
                $this->updateCourses($conflict->conflicting_member_course_id, '2024-3-6', $request->conflicting_course_day, $$request->conflicting_course_time);
            }


            $change_detected = true;
            $existing_schedule = json_decode($conflict->existing_member_course->schedule, true);
            foreach ($existing_schedule as $schedule_day) {
                if (day_code($schedule_day['value']) == $conflict->day) {
                    $duration = $schedule_day['duration'];
                }
                if (day_code($schedule_day['value']) == $request->conflicting_course_day and $schedule_day['time'] == $request->conflicting_course_time) {
                    $change_detected = false;
                }
            }

            if ($change_detected) {
                $existing_result = checkTeacherAvailabilityByDay($conflict->conflicting_member_course->teacher_id, $request->existing_course_time, $duration, $conflict->existing_member_course->student_id, $request->existing_course_day);

                if (!$existing_result[0]) {
                    session()->flash('danger', $existing_result[1]);
                    return redirect()->back();
                }

                $this->updateCourses($conflict->existing_member_course_id, '2024-3-6', $request->existing_course_day, $$request->existing_course_time);
            }


            session()->flash('success', "Conflict Resolved Successfully");
            return redirect()->back();
        } else {
            $conflicting_schedule = json_decode($conflict->conflicting_member_course->schedule, true);
            $change_detected = true;
            foreach ($conflicting_schedule as $schedule_day) {
                if (day_code($schedule_day['value']) == $conflict->day) {
                    $duration = $schedule_day['duration'];
                }
                if (day_code($schedule_day['value']) == $request->conflicting_course_day and $schedule_day['time'] == $request->conflicting_course_time) {
                    $change_detected = false;
                }
            }
            if ($change_detected) {
                $conflicting_result = checkTeacherAvailabilityByDay($conflict->conflicting_member_course->teacher_id, $request->conflicting_course_time, $duration, $conflict->conflicting_member_course->student_id, $request->conflicting_course_day);

                if (!$conflicting_result[0]) {
                    session()->flash('danger', $conflicting_result[1]);
                    return redirect()->back();
                }
                return $this->updateCourses($conflict->conflicting_member_course_id, '2024-3-6', $request->conflicting_course_day, $request->conflicting_course_time);
            }


            $change_detected = true;
            $existing_schedule = json_decode($conflict->existing_member_course->schedule, true);
            foreach ($existing_schedule as $schedule_day) {
                if (day_code($schedule_day['value']) == $conflict->day) {
                    $duration = $schedule_day['duration'];
                }
                if (day_code($schedule_day['value']) == $request->conflicting_course_day and $schedule_day['time'] == $request->conflicting_course_time) {
                    $change_detected = false;
                }
            }

            if ($change_detected) {
                $existing_result = checkTeacherAvailabilityByDay($conflict->conflicting_member_course->teacher_id, $request->existing_course_time, $duration, $conflict->existing_member_course->student_id, $request->existing_course_day);

                if (!$existing_result[0]) {
                    session()->flash('danger', $existing_result[1]);
                    return redirect()->back();
                }

                $this->updateCourses($conflict->existing_member_course_id, '2024-3-6', $request->existing_course_day, $$request->existing_course_time);
            }


            session()->flash('success', "Conflict Resolved Successfully");
            return redirect()->back();
        }
    }

    private function updateCourses($course_id, $start_date, $oldDay, $newDay, $newTime)
    {
        $course = MemberCourse::find($course_id);
        $schedule = json_decode($course->schedule, true);
        foreach ($schedule as $schedule_day) {
            if (day_code($schedule_day['value']) == $newDay) {
                $schedule_day['time'] = $newTime;
                break;
            }
        }

        $newSchedule = json_encode($schedule);
        $course->schedule = $newSchedule;
        $course->save();

        $parent = $course->parent;
        $parent_tz = $parent->timezone;
        $teacher = $course->teacher;
        $teacher_tz = $teacher->timezone;

        $time = Carbon::parse($newTime, $teacher_tz)->addDays($newDay - $oldDay);
        $teacher_date = $time->format('Y-m-d');
        $student_time = convertTimezone($time->format('H:i'), $teacher_tz, $parent_tz);
        $student_date = convertTimezone($time->format('Y-m-d'), $teacher_tz, $parent_tz);
        $admin_time = convertTimezone($time->format('H:i'), $teacher_tz, system_tz());
        $admin_date = convertTimezone($time->format('Y-m-d'), $teacher_tz, system_tz());

        MemberCourseDetails::where([['parent_id', $parent->id], ['teacher_id', $teacher->id], ['status', 1], ['day', $oldDay]])->update([
            'day' => $newDay,
            'teacher_time' => $time->format('H:i'),
            'student_time' => $student_time,
            'admin_time' => $admin_time,
            'teacher_date' => $teacher_date,
            'student_date' => $student_date,
            'admin_date' => $admin_date,
        ]);
    }
}
