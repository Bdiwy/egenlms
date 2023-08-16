<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('admins')->insert([
            'name' => 'Mahmoud Beshbeshy',
            'email' => 'mbTest@gmail.com',
            'username' => '12345',
//            'api_token' => 'Paid',
            'role' => 'SuperAdmin',
            'city' => 'Cairo',
            'country' => 'Egypt',
            'timezone' => '+3',
            'image' => 'test',
            'password' => Hash::make('123456'),
        ]);
        DB::table('settings')->insert([
            'company_name' => 'Egensolve',
        ]);
    }
}
