<?php

namespace Database\Factories;

use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Made-up messages for the tests.
 * رسائل وهمية للاختبارات
 *
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+90 500 000 00 00',
            'body' => fake()->paragraph(),
            'locale' => 'en',
        ];
    }
}
