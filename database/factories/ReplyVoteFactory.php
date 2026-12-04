<?php

namespace Database\Factories;

use App\Models\Reply;
use App\Models\ReplyVote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReplyVote>
 */
class ReplyVoteFactory extends Factory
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
            'reply_id' => Reply::factory(),
            'vote_type' => fake()->randomElement([-1, 1]),
        ];
    }
}
