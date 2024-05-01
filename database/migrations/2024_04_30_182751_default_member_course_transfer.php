<?php

use App\Models\MemberCourse;
use App\Models\DefaultMemberCourse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $member_courses = MemberCourse::withTrashed()->where('status', '!=', 5)->get();

        foreach ($member_courses as $member_course) {
            $data = [
                "member_course_id" => $member_course->id,
                "total_hours" => $member_course->total_hours,
                "price" => $member_course->price,
                "family_member_id" => $member_course->family_member_id,
                "parent_id" => $member_course->parent_id,
                "teacher_id" => $member_course->teacher_id,
                "parent_hour_rate" => $member_course->parent_hour_rate,
                "teacher_hour_rate" => $member_course->teacher_hour_rate,
                "course_id" => $member_course->course_id,
                "schedule" => $member_course->schedule,
                "deleted_at" => $member_course->deleted_at,
                "created_at" => $member_course->created_at,
                "updated_at" => $member_course->updated_at,
            ];
            DefaultMemberCourse::create($data);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
