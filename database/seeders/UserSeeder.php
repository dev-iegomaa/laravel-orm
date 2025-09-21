<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create();
        /**
         * create: generate data and insert it into database.
         */
        User::factory()->make();
        /**
         * make: generate data but not insert it into database.
         * so you make use insert OR create function to insert it into database.
         */
    }
}
