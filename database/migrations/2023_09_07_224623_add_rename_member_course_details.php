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
            $table->renameColumn('started_at', 't_start_at');
            $table->renameColumn('notify_at', 's_start_at');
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
            //
        });
    }
};
