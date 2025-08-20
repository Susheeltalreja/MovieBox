<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Movie;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Show>
 */
class ShowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Show_Movie' => Movie::inRandomOrder()->value('Movie_Name'),
            'Box_Price' => $this->faker->numberBetween(300, 600),
            'Platinum_Price' => $this->faker->numberBetween(600, 1000),
            'Gold_Price' => $this->faker->numberBetween(1000, 1500),

            'Show_City' => $this->faker->city(),
            'Show_location' => $this->faker->address(),

            'Show_Date' => $this->faker->date(),
            'Show_Time' => $this->faker->time('H:i'),


        ];
    }
}
