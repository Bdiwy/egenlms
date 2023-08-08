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
        Schema::table('settings', function (Blueprint $table) {
            $table->after('company_name',function ($table) {
                $table->string('address')->nullable()->default('15 mansouria st, Giza, Egypt');
                $table->string('phone')->nullable()->default('01111222222');
                $table->string('whatsapp')->nullable()->default('+201111122222');
                $table->string('email_info')->nullable()->default('info@email.com');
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
        Schema::table('settings', function (Blueprint $table) {
            //
        });
    }
};
