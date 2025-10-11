<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Message::class;

    public function definition(): array
    {
        $conversation = Conversation::inRandomOrder()->first();
        $senderId = [$conversation->user_one_id, $conversation->user_two_id][rand(0, 1)];

        return [
            'conversation_id' => $conversation->id,
            'sender_id' => $senderId,
            'message' => $this->faker->sentence,
            'image_path' => null,
            'voice_note_path' => null,
            'video_path' => null,
            'is_read' => $this->faker->boolean(80),
        ];
    }
}
