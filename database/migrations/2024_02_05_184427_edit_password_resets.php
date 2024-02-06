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
        // Drop the existing created_at column
        Schema::table('password_resets', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->dropColumn('token');
        });
        // Add an auto-incrementing primary key column (id) before the email column
        Schema::table('password_resets', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('token');
        });

        // Drop the existing created_at column
        Schema::table('password_resets', function (Blueprint $table) {
            $table->dropColumn('created_at');
        });

        // Add timestamps
        Schema::table('password_resets', function (Blueprint $table) {
            $table->timestamps();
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
