<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index() {
        $timezones = Student::distinct()->pluck('timezone');
        $timezones_with_possible_conflicts = [];
        foreach ($timezones as $timezone) {
            $today = Carbon::now();
            $transitionDate = $this->getNextTransitionDate($timezone);
            if ($transitionDate !== false && $today->isSameDay($transitionDate)) {
                $timezones_with_possible_conflicts[] = $timezone;
            }
        }

        if (count($timezones_with_possible_conflicts) > 0) {
            $teachers = Teacher::select('id')->get();
            $conflicts = [];
            foreach ($teachers as $teacher) {
                $member_courses = $teacher->member_courses()->whereIn('status', [0, 1, 2])->select('id', 'schedule', 'parent_id')->get();
                $teacher_schedule = [];
                foreach ($member_courses as $course) {
                    $parent_tz = $course->parent->timezone;
                    foreach (json_decode($course->schedule) as $day) {
                        $day_code = day_code($day->value);
                        $time = $day->time;
                        $duration = $day->duration;
                        $carbonTime = Carbon::parse($time, $parent_tz);
                        $adjustedTime = $carbonTime;

                        // Check if the parent timezone observes DST
                        if ($this->isDaylightSavingTime($parent_tz)) {
                            // Add 1 hour if DST is observed
                            $adjustedTime->addHour();
                            if (!$adjustedTime->isSameDay($carbonTime)) {
                                $day_code = ($day_code + 8) % 7; //get tomorrow
                            }
                        } else {
                            // Subtract 1 hour if DST is not observed
                            $adjustedTime->subHour();
                            if (!$adjustedTime->isSameDay($carbonTime)) {
                                $day_code = ($day_code + 6) % 7; //get yesterday
                            }
                        }

                        // New schedule entry
                        $newEntry = [
                            "day" => $day_code,
                            "time" => $adjustedTime, // Format the adjusted time
                            "duration" => $duration,
                            "course_id" => $course->id,
                        ];

                        // Check for conflicts
                        $newStart = $adjustedTime;
                        $newEnd = $newStart->copy()->addMinutes($duration);
                        foreach ($teacher_schedule as $existingEntry) {
                            $existStart = $existingEntry['time'];
                            $existEnd = $existStart->copy()->addMinutes($existingEntry['duration']);

                            if ($existingEntry['day'] == $day_code) {
                                // Check for overlap
                                if (
                                    // Conditions for overlap
                                    ($newStart < $existEnd && $newEnd > $existStart) ||
                                    ($newEnd > $existStart && $newStart < $existEnd) ||
                                    ($newStart <= $existStart && $newEnd >= $existEnd) ||
                                    ($existStart <= $newStart && $existEnd >= $newEnd) ||
                                    ($newStart == $existStart && $newEnd == $existEnd)
                                ) {
                                    $conflicts[] = [
                                        'teacher_id' => $teacher->id,
                                        'existing_entry' => $existingEntry,
                                        'new_entry' => $newEntry
                                    ];
                                }
                            }

                            // Add new entry to the schedule
                            $teacher_schedule[] = $newEntry;
                        }
                    }
                }
            }
            return $conflicts;
        }
    }

    function getNextTransitionDate($timezone)
    {
        // Get the current date
        $currentDate = Carbon::now($timezone);

        // Get the transition dates
        $transitions = timezone_transitions_get(timezone_open($timezone));

        // Filter out the transitions that are in the future and are DST changes
        $futureTransitions = array_filter($transitions, function ($transition) use ($currentDate) {
            return $transition['ts'] > $currentDate->timestamp && $transition['isdst'];
        });

        // Sort the future transitions by timestamp
        usort($futureTransitions, function ($a, $b) {
            return $a['ts'] - $b['ts'];
        });

        // Get the next transition date
        $nextTransition = reset($futureTransitions);

        // Output the next transition date
        if ($nextTransition) {
            return Carbon::createFromTimestamp($nextTransition['ts'], $timezone)->midDay();
        }

        return false;
    }

    function isDaylightSavingTime($timezone)
    {
        // Get the current date in the specified timezone
        $currentDate = Carbon::now($timezone);

        // Get the transition dates for daylight saving time
        $transitions = array_chunk(timezone_transitions_get(timezone_open($timezone)), 1);

        foreach ($transitions as $transition) {
            // Check if the current date is between the start and end of daylight saving time
            if (count($transition) == 2) {
                if ($currentDate->between(Carbon::createFromTimestamp($transition[0]['ts']), Carbon::createFromTimestamp($transition[1]['ts']))) {
                    return false; // It's daylight saving time
                }
            }
        }

        return true; // It's standard time
    }
}
