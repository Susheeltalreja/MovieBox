<?php

namespace Database\Factories;

use App\Models\Show;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'show_id' => Show::inRandomOrder()->first()?->id ?? 1,
            'user_id' => 2,
            'Name' => 'Test User',
            'Email' => 'test@example.com',
            'Ticket_Type' => $this->faker->randomElement(['Box', 'Platinum', 'Gold']),
            'Total_Buy' => $this->faker->numberBetween(1, 5),

        ];
    }
}

