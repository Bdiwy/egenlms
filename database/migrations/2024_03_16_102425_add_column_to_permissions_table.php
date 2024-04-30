<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('section_id')->nullable()->after('id');
        });

        Schema::table('permissions', function (Blueprint $table) {
            // Retrieve all records from the table
            $records = DB::table('permissions')->select('id', 'display_name')->get();

            // Loop through each record and update the section_id
            $sectionId = null;
            foreach ($records as $record) {
                // Check if display_name contains 'span'
                if (str_contains($record->display_name, 'span')) {
                    // If it contains 'span', set the section_id to its own id
                    $sectionId = $record->id;
                } else {
                    DB::table('permissions')->where('id', $record->id)->update(['section_id' => $sectionId]);
                }
            }
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permissions', function (Blueprint $table) {
            //
        });
    }
};
