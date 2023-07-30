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
        Schema::table('member_course_details', function (Blueprint $table) {
            $table->after('teacher_id',function ($table){
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->foreign('admin_id')->references('id')->on('admins')->onDelete('SET NULL');
            });
            $table->after('type',function ($table) {

                $table->string('class_status')->nullable();
                $table->unsignedBigInteger('accounting_statement');



                $table->unsignedBigInteger('active_course_id')->nullable();
                $table->foreign('active_course_id')->references('id')->on('courses')->onDelete('SET NULL');
                
                $table->unsignedBigInteger('member_course_id')->nullable()->change();
                // $table->foreign('member_course_id')->references('id')->on('member_courses')->onDelete('cascade');


            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('member_course_details', function (Blueprint $table) {
            $table->dropColumn('member_course_id');
            
        });
    }
};
