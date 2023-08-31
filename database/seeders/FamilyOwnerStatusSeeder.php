<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FamilyOwnerStatusSeeder extends Seeder
{
    public function run()
    {
        DB::table('family_owner_statuses')->insert([
            'name' => 'Active',
        ]);
        DB::table('family_owner_statuses')->insert([
            'name' => 'Deactive',
        ]);
        DB::table('family_owner_statuses')->insert([
            'name' => 'Suspended',
        ]);


    }
}
