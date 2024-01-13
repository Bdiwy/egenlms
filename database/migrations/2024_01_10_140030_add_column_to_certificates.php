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
      Schema::table('certificates', function (Blueprint $table) {
        // تأكد من عدم وجود العمود course_id مسبقًا
        if (!Schema::hasColumn('certificates', 'member_course_id')) {
            $table->unsignedBigInteger('member_course_id')->nullable()->after('student_id');
            $table->foreign('member_course_id')->references('id')->on('member_courses')->onDelete('SET NULL');
        }
    
        // قم بالتحقق من وجود العمود قبل إجراء التغيير
        if (Schema::hasColumn('certificates', 'teacher_name')) {
            $table->string('teacher_name')->nullable()->change();
        }
    
        if (Schema::hasColumn('certificates', 'student_name')) {
            $table->string('student_name')->nullable()->change();
        }
    
        // قم بإزالة المفتاح الخارجي لعمود student_id إذا كان موجودًا
        if (Schema::hasColumn('certificates', 'student_id')) {
            $table->dropForeign(['student_id']);
            $table->dropColumn('student_id');
        }
    
        // تأكد من عدم وجود العمود family_member_id مسبقًا
        if (!Schema::hasColumn('certificates', 'family_member_id')) {
            $table->unsignedBigInteger('family_member_id')->nullable()->after('member_course_id');
            $table->foreign('family_member_id')->references('id')->on('family_members')->onDelete('SET NULL');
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
        Schema::table('certificates', function (Blueprint $table) {
            //
        });
    }
};
