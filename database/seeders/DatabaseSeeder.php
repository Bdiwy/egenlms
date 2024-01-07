<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            RolesSeeder::class,
            AdminSeeder::class,
//            StudentSeeder::class,
//            TeacherSeeder::class,
//            FamilyMembersSeeder::class,

//            TrialStatusSeeder::class,
           FamilyOwnerStatusSeeder::class,
        ]);
    }
}
