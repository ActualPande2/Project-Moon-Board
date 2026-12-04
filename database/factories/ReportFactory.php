<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reporter_id' => User::factory(),
            'reportable_type' => Thread::class,
            'reportable_id' => Thread::factory(),
            'reason' => fake()->randomElement(['spam', 'harassment', 'hate', 'inappropriate', 'other']),
            'details' => fake()->optional()->sentence(),
            'status' => 'pending',
        ];
    }
}
