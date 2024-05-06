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
            // Drop the email index if it exists
            $table->dropIndex('new_requests_email_unique');

            // Drop the phone index if it exists
            $table->dropIndex('new_requests_phone_unique');
        });
    }

    public function down()
    {
        Schema::table('new_requests', function (Blueprint $table) {
            // Add back the unique constraint for email column
            $table->unique('email', 'new_requests_email_unique');

            // Add back the unique constraint for phone column
            $table->unique('phone', 'new_requests_phone_unique');
        });
    }
};
