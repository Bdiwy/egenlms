<?php

namespace Database\Seeders;

use App\Models\Dropdowncourse;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use App\Models\SystemNotify;
use App\Models\passwordsUpdate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $developeruser = User::create([
            'name' => 'System Bot',
            'email' => 'bot@gmail.com',
            'username' => '987654321',
            'phone' => '01153198183',
            'image' => "https://ui-avatars.com/api/?name=System+Bot&background=random&rounded=true&bold=true&uppercase=true",
            'password' => '123456',
        ]);
        $ownerUser = User::create([
            'name' => 'Owner',
            'email' => 'owner@gmail.com',
            'username' => '12345',
            'phone' => '011111111111',
            'image' => "https://ui-avatars.com/api/?name=Company+Owner&background=random&rounded=true&bold=true&uppercase=true",
            'password' => '123456',
        ]);
        passwordsUpdate::updateOrCreate([
            'user_id'       => $developeruser->id,
            'user_type'     => '3'
        ], ['password'       => "123456"]);
        passwordsUpdate::updateOrCreate([
            'user_id'       => $ownerUser->id,
            'user_type'     => '3'
        ], ['password'       => "123456"]);

        SystemNotify::create([
            "appnotifiy" => '0',
            "invoice" => '0',
            "classreminder" => '0',
            "class_updates" => '0',
            "course_updates" => '0',
            "family_status" => '0',
            "salaries" => '0',
        ]);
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
        DB::table('settings')->insert([
            'company_name' => 'Egensolve',
            'address' => "15 Giza st,",
            'city' => "Giza Governorate",
            'country' => "Egypt",
            // 'city' => "Cairo",
        ]);

        $developeruser->attachRole('developer');
        $ownerUser->attachRole('owner');
        $permissions = Permission::all();
        $developeruser->attachPermissions($permissions);
        $ownerUser->attachPermissions($permissions);


    }
}
