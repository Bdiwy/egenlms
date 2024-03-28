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
        $show_group_perm = Permission::updateOrCreate([
            'name' => 'show-groups',
            'display_name' => '<span class="badge bg-primary">Show Groups</span>',
            'description' => '',
        ]);

        $create_group = Permission::updateOrCreate([
            'name' => 'create-group',
            'display_name' => 'Create Groups',
            'section_id' => $show_group_perm->id,
            'description' => '',
        ]);

        $edit_group = Permission::updateOrCreate([
            'name' => 'edit-group',
            'display_name' => 'Edit Groups',
            'section_id' => $show_group_perm->id,
            'description' => '',
        ]);



        $add_remove_students_from_group = Permission::updateOrCreate([
            'name' => 'add-or-remove-students-group',
            'display_name' => 'Add Or Remove Students',
            'section_id' => $show_group_perm->id,
            'description' => '',
        ]);

        $edit_student_teacher_hour_rate = Permission::updateOrCreate([
            'name' => 'edit-student-and-teacher-hour-rate',
            'display_name' => 'Edit Teacher & Student Hour Rate',
            'section_id' => $show_group_perm->id,
            'description' => '',
        ]);
    }
}
