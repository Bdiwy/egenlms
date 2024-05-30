<?php

namespace Database\Seeders;

use App\Models\Dropdowncourse;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class NotiCourse extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Dropdowncourse::create([
            "columnstudent1" => '0',
            "columnstudent2" => '0',
            "columnstudent3" => '0',
            "columnstudent4" => '0',
            "columnstudent5" => '0',
            "columnteacher1" => '0',
            "columnteacher2" => '0',
            "columnteacher3" => '0',
            "columnteacher4" => '0',
            "columnteacher5" => '0',
        ]);
    }
}
