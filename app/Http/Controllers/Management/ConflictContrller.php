<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Conflicts;
use App\Models\DefaultMemberCourse;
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
        $request->validate([
            "conflict_id" => 'required|numeric|min:1',
            "conflicting_course_day" => 'required|numeric|min:0|max:6',
            "existing_course_day" => 'required|numeric|min:0|max:6',
            "conflicting_course_time" => 'required',
            "existing_course_time" => 'required',
            "resolve_type" => 'required|numeric|min:0|max:1'
        ]);

        $conflict = Conflicts::find($request->conflict_id);

        if ($request->conflicting_course_day == $request->existing_course_day) {
            if ($request->conflicting_course_time == $request->existing_course_time) {
                session()->flash('danger', "Please Provide 2 Different Times");
                return redirect()->back();
            }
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

        $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
            ->where([['teacher_id', $request->teacher_id], ['student_id', '!=', $conflict->conflicting_member_course->family_member_id]])
            ->whereJsonContains('schedule', ['value' => day_name($request->conflicting_course_day, 'short')])
            ->whereHas('member_course', function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            })
            ->get();
        $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration', 'day')
            ->where([['teacher_id', $request->teacher_id], ['student_id', '!=', $conflict->conflicting_member_course->family_member_id], ['day', $request->conflicting_course_day]])
            ->whereIn('class_status', ['0', '1', '2', '3'])
            ->get();

        if ($change_detected) {
            $conflicting_result = checkAvailablitiyTeacher($request->conflicting_course_time, $duration, $default_courses, $check_sessions);

            if (!$conflicting_result[0]) {
                session()->flash('danger', $conflicting_result[1]);
                return redirect()->back();
            }

            if ($request->resolve_type == 0) {
                $start_date = Carbon::now(system_tz());
            } else {
                $start_date = Carbon::parse($conflict->conflict_date, 'UTC');
            }
            $this->updateCourses($conflict->conflicting_member_course_id, $start_date, $conflict->day, $request->conflicting_course_day, $conflict->teacher_time, $request->conflicting_course_time);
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

        $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
            ->where([['teacher_id', $request->teacher_id], ['student_id', '!=', $conflict->conflicting_member_course->family_member_id]])
            ->whereJsonContains('schedule', ['value' => day_name($request->existing_course_day, 'short')])
            ->whereHas('member_course', function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            })
            ->get();
        $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration', 'day')
            ->where([['teacher_id', $request->teacher_id], ['student_id', '!=', $conflict->conflicting_member_course->family_member_id], ['day', $request->existing_course_day]])
            ->whereIn('class_status', ['0', '1', '2', '3'])
            ->get();

        if ($change_detected) {
            $existing_result = checkAvailablitiyTeacher($request->existing_course_time, $duration, $default_courses, $check_sessions);

            if (!$existing_result[0]) {
                session()->flash('danger', $existing_result[1]);
                return redirect()->back();
            }

            if ($request->resolve_type == 0) {
                $start_date = Carbon::now(system_tz());
            } else {
                $start_date = Carbon::parse($conflict->conflict_date, 'UTC');
            }

            $this->updateCourses($conflict->existing_member_course_id, $start_date, $conflict->day, $request->existing_course_day, $conflict->teacher_time, $request->existing_course_time);
        }

        $conflict->update([
            "status" => 1,
        ]);

        session()->flash('success', "Conflict Resolved Successfully");
        return redirect()->back();
    }

    private function updateCourses($course_id, $start_date, $oldDay, $newDay, $oldTime, $newTime)
    {
        $course = MemberCourse::find($course_id);
        $parent = $course->parent;
        $parent_tz = $parent->timezone;
        $teacher = $course->teacher;
        $teacher_tz = $teacher->timezone;
        $newSchedule = json_decode($course->schedule, true);

        $teacher_time = Carbon::parse($oldTime, 'UTC');
        $stundent_time = $teacher_time->copy()->addHours($this->getTimezoneDiff($parent_tz, $teacher_tz));

        // check/get student day
        $day_diff = $teacher_time->diffInDays($stundent_time);
        if ($day_diff == 1) {
            $oldDay = ($oldDay + 8) % 7;
        } else if ($day_diff == -1) {
            $oldDay = ($oldDay + 6) % 7;
        }

        // update course schedule
        $teacher_time = Carbon::parse($newTime, 'UTC');
        $new_stundent_time = $teacher_time->copy()->addHours($this->getTimezoneDiff($teacher_tz, $parent_tz));
        foreach ($newSchedule as &$schedule_day) {
            if (day_code($schedule_day['value']) == $oldDay) {
                $schedule_day['time'] = $new_stundent_time->format('H:i');
                if ($oldDay != $newDay) {
                    $schedule_day['value'] = day_name($newDay, 'short');
                }
                break;
            }
        }
        unset($schedule_day); // Unset the reference to avoid any unintended modifications later
        $course->schedule = json_encode($newSchedule);
        $course->save();

//        $this->checkTeacherSchedule($course);

        $sessions = MemberCourseDetails::where([['parent_id', $parent->id], ['teacher_id', $teacher->id], ['status', 1], ['day', $oldDay]])->whereDate('student_date', '>=', $start_date)->get();

        foreach ($sessions as $session) {
            $day_diff = $newDay - $oldDay;
            $teacher_date = Carbon::parse($session->teacher_date, $teacher_tz)->addDays($day_diff)->format('Y-m-d');
            $student_date = Carbon::parse($session->student_date, $parent_tz)->addDays($day_diff)->format('Y-m-d');
            $admin_date = Carbon::parse($session->admin_date, $parent_tz)->addDays($day_diff)->format('Y-m-d');
            $admin_time = convertTimezone($teacher_time->format('H:i'), $teacher_tz, system_tz());
            $session->update([
                'day' => $newDay,
                'teacher_time' => $teacher_time->format('H:i'),
                'student_time' => $new_stundent_time->format('H:i'),
                'admin_time' => $admin_time,
                'teacher_date' => $teacher_date,
                'student_date' => $student_date,
                'admin_date' => $admin_date,
            ]);
        }
    }
}
