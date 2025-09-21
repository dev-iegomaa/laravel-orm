<?php

namespace Database\Seeders;

use Database\Factories\AdminFactory;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        UserFactory::new()->count(2)->create();
        AdminFactory::new()->count(2)->create();
    }
}
