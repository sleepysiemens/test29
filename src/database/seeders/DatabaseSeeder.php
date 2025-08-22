<?php

namespace Database\Seeders;

use App\Models\User;
use Exception;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        try {
            if (! User::query()->exists()) {
                User::factory()->create([
                    'name'     => 'Test User',
                    'email'    => 'test@example.com',
                    'password' => 'test1234',
                ]);

                User::factory()->create([
                    'name'     => 'Second User',
                    'email'    => 'test2@example.com',
                    'password' => 'test1234',
                ]);
            }

            $this->call([
                TestDataSeeder::class,
            ]);
        } catch (Exception) {}
    }
}
