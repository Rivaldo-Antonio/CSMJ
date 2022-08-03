<?php

namespace Database\Seeders;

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

        \App\Models\CourtsFirstInstance::factory(1)->create();
        \App\Models\CourteOfRelationship::factory(1)->create();
        \App\Models\SupremeCourt::factory(1)->create();
        \App\Models\ExecutiveSecretary::factory(1)->create();
        \App\Models\AboutCsmj::factory(1)->create();
        \App\Models\President::factory(1)->create();
        \App\Models\MessagePresident::factory(1)->create();
        \App\Models\InformationNote::factory(1)->create();
        \App\Models\Defini::factory(1)->create();
        \App\Models\User::factory(1)->create();
        \App\Models\Configuration::factory(1)->create();
    }
}
