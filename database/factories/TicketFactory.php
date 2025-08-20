<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $box = $this->faker->numberBetween(20, 80);
        $platinum = $this->faker->numberBetween(20, 80);
        $total = $this->faker->numberBetween(100, 300);

        return [
            'Box_Ticket' => $box,
            'Platinum_Ticket' => $platinum,
            'Gold_Ticket' => $total - ($box + $platinum),
            'Total_Ticket' => $total,
        ];
    }
}
