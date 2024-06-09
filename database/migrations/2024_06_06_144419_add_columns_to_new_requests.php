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
            $table->after('note',function($table) {
                $table->string('timezone')->nullable();
                $table->string('children')->nullable();
                $table->string('hear_from')->nullable();
                $table->string('coupone_code')->nullable();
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
