<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Conversation>
 */
class ConversationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Conversation::class;

    public function definition(): array
    {
        $user1 = User::inRandomOrder()->where('is_admin', 0)->first();
        $user2 = User::where('is_admin', 0)->where('id', '!=', $user1->id)->inRandomOrder()->first();

        return [
            'user_one_id' => $user1->id,
            'user_two_id' => $user2->id,
        ];
    }
}
