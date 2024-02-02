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
        Schema::table('stopstudents', function (Blueprint $table) {
            $table->after('note',function($table){
                $table->string('courses_status')->nullable();
                $table->date('returned_at')->nullable();  // system timezone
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
        Schema::table('stopstudents', function (Blueprint $table) {
            //
        });
    }
};
