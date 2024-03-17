<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $create_group = Permission::create([
            'name' => 'create-group',
            'display_name' => 'Create Groups',
            'section_id' => 124,
            'description' => '',
        ]);

        $edit_group = Permission::create([
            'name' => 'edit-group',
            'display_name' => 'Edit Groups',
            'section_id' => 124,
            'description' => '',
        ]);



        $add_remove_students_from_group = Permission::create([
            'name' => 'add-or-remove-students-group',
            'display_name' => 'Add Or Remove Students',
            'section_id' => 124,
            'description' => '',
        ]);

        $edit_student_teacher_hour_rate = Permission::create([
            'name' => 'edit-student-and-teacher-hour-rate',
            'display_name' => 'Edit Teacher & Student Hour Rate',
            'section_id' => 124,
            'description' => '',
        ]);
    }
}
