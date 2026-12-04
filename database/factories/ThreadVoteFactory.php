<?php

namespace Database\Factories;

use App\Models\Thread;
use App\Models\ThreadVote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ThreadVote>
 */
class ThreadVoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'thread_id' => Thread::factory(),
            'vote_type' => fake()->randomElement([-1, 1]),
        ];
    }
}
