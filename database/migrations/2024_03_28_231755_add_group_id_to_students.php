<?php

use App\Models\Student;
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
        Schema::table('students', function (Blueprint $table) {
            $table->after('group_id',function($table){
                $table->string('group_name')->nullable();
            });
        });
        Schema::table('students', function (Blueprint $table) {

            $students = Student::select('id','group_id')->whereNotNull('group_id')->get();
            $con = new Controller;
            foreach ($students as $student)
            {
                $group_name = $student->group_id;
                $groupID = $con->getGroupId($group_name, $student->phone);
                Student::find($student->id)->update([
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
        Schema::table('students', function (Blueprint $table) {
            //
        });
    }
};
