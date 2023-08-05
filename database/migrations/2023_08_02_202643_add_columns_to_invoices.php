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
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropForeign('invoices_family_member_id_foreign');
            $table->dropForeign('invoices_member_course_id_foreign');
            $table->dropForeign('invoices_course_id_foreign');
            $table->dropForeign('invoices_student_id_foreign');

            $table->dropColumn('member_course_id');
            $table->dropColumn('family_member_id');
            $table->dropColumn('course_id');

            $table->after('status',function($table) {
                $table->date('due_date')->nulable();
                $table->string('getway')->nulable();
                $table->unsignedBigInteger('parent_id');
                $table->foreign('parent_id')->references('id')->on('students')->onDelete('cascade');
                
            });
            $table->after('id',function ($table){
                $table->string('serial')->unique();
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
        Schema::table('invoices', function (Blueprint $table) {
            //
        });
    }
};
