<?php

namespace Database\Seeders;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $reporter = User::query()->first();
        $thread = Thread::query()->first();

        if (! $reporter instanceof User || ! $thread instanceof Thread) {
            return;
        }

        $thread->reports()->firstOrCreate(
            ['reporter_id' => $reporter->getKey()],
            [
                'reason' => 'other',
                'details' => 'Example report for local development.',
                'status' => 'pending',
            ],
        );
    }
}
