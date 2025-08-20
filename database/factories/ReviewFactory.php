<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Register;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => Register::inRandomOrder()->first()->User_Id ?? 1, // fallback 1
            'show_movie' => $this->faker->randomElement([
                'Inception',
                'Interstellar',
                'Avengers',
                'Batman',
                'Spiderman'
            ]),
            'comment' => $this->faker->sentence(10),
            'rating' => $this->faker->numberBetween(1, 5),
        ];
    }
}
