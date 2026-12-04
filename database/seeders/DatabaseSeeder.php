<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            AdminUserSeeder::class,
        ]);

        User::query()->firstOrCreate(
            ['email' => 'test@gmail.com'],
            ['name' => 'Test User', 'password' => 'password123'],
        );

        $existingUserCount = User::query()->count();

        if ($existingUserCount < 10) {
            User::factory(10 - $existingUserCount)->create();
        }

        $this->call(DiscussionSeeder::class);
    }
}
