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
        // Drop columns if they exist
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('certificates', 'date_certificate')) {
                $table->dropColumn('date_certificate');
            }
        });

        // Add columns with default value null
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('description', 255)->nullable()->after('student_name');
            $table->string('date_certificate', 255)->nullable()->after('image');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('certificates', function (Blueprint $table) {
            //
        });
    }
};
