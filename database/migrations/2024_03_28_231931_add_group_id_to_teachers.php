<?php

use App\Models\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->after('group_id', function ($table) {
                $table->string('group_name')->nullable();
            });
        });
        Schema::table('teachers', function (Blueprint $table) {

            $students = Teacher::select('id', 'group_id')->whereNotNull('group_id')->get();
            $con = new Controller;
            foreach ($students as $student) {
                $group_name = $student->group_id;
                $groupID = $con->getGroupId($group_name, $student->phone);
                Teacher::find($student->id)->update([
                    "group_name" => $group_name,
                    'group_id' => $groupID
                ]);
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
        Schema::table('teachers', function (Blueprint $table) {
            
        });
    }
};
