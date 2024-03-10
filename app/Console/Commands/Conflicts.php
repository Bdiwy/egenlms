<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Console\Command;

class Conflicts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'conflicts:store';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $timezones = Student::distinct()->pluck('timezone');
        $timezones_with_possible_conflicts = [];
        $timezones_with_possible_conflicts[] = "Europe/London";
        foreach ($timezones as $timezone) {
            $today = $this->getCurrentTimeInTimezone($timezone);
            $transitionDate = $this->getNextTransitionDate($timezone);
            if ($transitionDate !== false && $transitionDate->between($today, $today->copy()->addWeek(), true)) {
                $timezones_with_possible_conflicts[] = $timezone;
            }
        }
        if (count($timezones_with_possible_conflicts) > 0) {
            $teachers = Teacher::select('id')->get();
            $conflicts = [];
            foreach ($teachers as $teacher) {
                $member_courses = $teacher->member_courses()->whereIn('status', [0, 1, 2])->select('id', 'schedule', 'parent_id', 'teacher_id')->get();
                $teacher_schedule = [];
                foreach ($member_courses as $course) {
                    $parent_tz = $course->parent->timezone;
                    $teacher_tz = $course->teacher->timezone;
                    foreach (json_decode($course->schedule) as $day) {
                        $day_code = day_code($day->value);
                        $time = $day->time;
                        $duration = $day->duration;
                        $student_time = Carbon::parse($time, 'UTC');
                        $teacher_time = $student_time->copy()->addHours($this->getTimezoneDiff($parent_tz, $teacher_tz));

                        // check/get teacher day
                        $day_diff = $student_time->diffInDays($teacher_time);
                        if ($day_diff == 1) {
                            $day_code = ($day_code + 8) % 7;
                        } else if ($day_diff == -1) {
                            $day_code = ($day_code + 6) % 7;
                        }

                        // Check if the parent timezone observes DST
                        if (in_array($parent_tz, $timezones_with_possible_conflicts)) {
                            if ($this->isDaylightSavingTime($parent_tz)) {
                                // Add 1 hour if DST is observed
                                $teacher_time->addHour();
                                if (!$teacher_time->isSameDay($student_time->addHours($this->getTimezoneDiff($parent_tz, $teacher_tz)))) {
                                    $day_code = ($day_code + 8) % 7; //get tomorrow
                                }
                            } else {
                                // Subtract 1 hour if DST is not observed
                                $teacher_time->subHour();
                                if (!$teacher_time->isSameDay($student_time->addHours($this->getTimezoneDiff($parent_tz, $teacher_tz)))) {
                                    $day_code = ($day_code + 6) % 7; //get yesterday
                                }
                            }
                        }

                        // New schedule entry
                        $newEntry = [
                            "day" => $day_code,
                            "time" => $teacher_time,
                            "duration" => $duration,
                            "course_id" => $course->id,
                        ];

                        if (in_array($parent_tz, $timezones_with_possible_conflicts)) {
                            // Check for conflicts
                            $newStart = $teacher_time;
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
                                        $transitionDate = $this->getNextTransitionDate($parent_tz);
                                        $conflicts[] = [
                                            'conflict_date' => $transitionDate,
                                            'existing_entry' => $existingEntry,
                                            'new_entry' => $newEntry
                                        ];
                                    }
                                }
                            }
                        }
                        $teacher_schedule[] = $newEntry;
                    }
                }
            }

            foreach ($conflicts as $conflict) {
                \App\Models\Conflicts::updateOrCreate([
                    "conflicting_member_course_id" => $conflict['new_entry']['course_id'],
                    "existing_member_course_id" => $conflict['existing_entry']['course_id'],
                    "day" => $conflict['existing_entry']['day'],
                    "teacher_time" => $conflict['new_entry']['time'],
                    "conflict_date" => $conflict['conflict_date'],
                ]);
            }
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
            return Carbon::createFromTimestamp($nextTransition['ts'], $timezone)->startOfDay();
        }

        return false;
    }

    private function isDaylightSavingTime($timezone)
    {
        $currentDate = $this->getCurrentTimeInTimezone($timezone);

        // Get the transition dates for daylight saving time
        $transitions = array_chunk(timezone_transitions_get(timezone_open($timezone)), 2);

        foreach ($transitions as $transition) {
            // Check if the current date is between the start and end of daylight saving time
            if (count($transition) == 2 && isset($transition[0]['ts'], $transition[1]['ts'])) {
                // Check if the timestamps are valid
                if ($transition[0]['ts'] > 0 && $transition[1]['ts'] > 0) {
                    // Create Carbon instances from valid timestamps
                    $startTransition = Carbon::createFromTimestamp($transition[1]['ts']);
                    $endTransition = Carbon::createFromTimestamp($transition[0]['ts']);

                    // Check if the current date is between the start and end of daylight saving time
                    if ($currentDate->between($startTransition, $endTransition)) {
                        return true; // It's daylight saving time
                    }
                }
            }
        }
        return false; // It's standard time
    }

    private function getTimezoneDiff($tz1, $tz2 = 'UTC')
    {
        // Get the time difference from $tz1 to $tz2
        $diff1 = $this->getDifferenceInHours($tz1, $tz2);

        // Get the time difference from $tz2 to $tz1
        $diff2 = $this->getDifferenceInHours($tz2, $tz1);

        // Return the maximum absolute difference
        return max(abs($diff1), abs($diff2)) * ($diff1 <=> $diff2);
    }

    private function getDifferenceInHours($tz1, $tz2)
    {
        $tz1_time = $this->getCurrentTimeInTimezone($tz1);
        $tz2_time = $this->getCurrentTimeInTimezone($tz2);
        return $tz1_time->diffInHours($tz2_time);
    }

    private function getCurrentTimeInTimezone($timezone)
    {
        $local = Carbon::now($timezone);
        $local_offset = $local->getOffset() / 3600;
        $local->addHours($local_offset);
        return $local;
    }
}
