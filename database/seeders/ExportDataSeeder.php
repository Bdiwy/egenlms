<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExportDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $export_courses = Permission::create([
            'name' => 'export-course',
            'display_name' => 'Export Courses',
            'description' => 'Export Courses',
        ]);
        $export_classes = Permission::create([
            'name' => 'export-classes',
            'display_name' => 'Export Classes',
            'description' => 'Export Classes',
        ]);
    }
}
