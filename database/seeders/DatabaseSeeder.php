<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'sathishreddy.np@gmail.com'],
            [
                'name' => 'Sathish Reddy NP',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $this->call(ProductSeeder::class);
    }
}
