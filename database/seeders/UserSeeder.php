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
        /**
         * First way
         */
        User::factory()->create([
            'email_verified_at' => now(),
            'is_admin' => 1,
        ]);

        /**
         * Second way
         */
        User::factory()->state([
            'email_verified_at' => now(),
            'is_admin' => 0,
        ])->create();
    }
}
