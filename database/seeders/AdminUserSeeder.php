<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@gmail.com']);

        if (! $admin->exists) {
            $admin->name = 'Project Moon Admin';
            $admin->password = 'adminpass123';
        }

        $admin->role = 'admin';
        $admin->save();

        $moderator = User::query()->firstOrNew(['email' => 'moderator@gmail.com']);

        if (! $moderator->exists) {
            $moderator->name = 'Project Moon Moderator';
            $moderator->password = 'modpass123';
        }

        $moderator->role = 'moderator';
        $moderator->save();
    }
}
