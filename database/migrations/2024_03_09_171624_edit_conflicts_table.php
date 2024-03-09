<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('conflicts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('conflicting_member_course_id');
            $table->dropConstrainedForeignId('existing_member_course_id');
        });

        Schema::table('conflicts', function (Blueprint $table) {
            $table->unsignedBigInteger('conflicting_member_course_id')->after('id');
            $table->unsignedBigInteger('existing_member_course_id')->after('id');

            $table->foreign('conflicting_member_course_id')->references('id')->on('member_courses')->cascadeOnDelete();
            $table->foreign('existing_member_course_id')->references('id')->on('member_courses')->cascadeOnDelete();
        });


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
