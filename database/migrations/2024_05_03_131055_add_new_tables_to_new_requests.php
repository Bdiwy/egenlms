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
        Schema::table('new_requests', function (Blueprint $table) {
            $table->after('status',function($table){
                $table->string('trial_date')->nullable();
                $table->string('trial_time')->nullable();
                $table->string('teacher')->nullable();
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
        Schema::table('new_requests', function (Blueprint $table) {
            //
        });
    }
};
