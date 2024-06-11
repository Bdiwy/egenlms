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
        Schema::table('groups', function (Blueprint $table) {
            $table->string('t_hour_rate')->change();
            $table->string('s_hour_rate')->change();
        });

        Schema::table('member_courses', function (Blueprint $table) {
            $table->string('parent_hour_rate')->change();
            $table->string('teacher_hour_rate')->change();
            $table->string('price')->change();
        });

        Schema::table('default_member_courses', function (Blueprint $table) {
            $table->string('parent_hour_rate')->change();
            $table->string('teacher_hour_rate')->change();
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
