<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FamilyOwnerStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('family_owner_statuses')->insert([
            'name' => 'Active',
        ]);
        DB::table('family_owner_statuses')->insert([
            'name' => 'Deactivated',
        ]);
        DB::table('family_owner_statuses')->insert([
            'name' => 'Suspended',
        ]);
    }
}
