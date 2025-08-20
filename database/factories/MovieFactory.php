<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "Movie_Name" => $this->faker->words(2, true),
            "Movie_Category" => $this->faker->word(),
            "Movie_Language" => $this->faker->languageCode(),
            "Movie_Date" => $this->faker->date(),
            "Movie_Duration" => $this->faker->numberBetween(90, 180),
            "Movie_Rating" => $this->faker->randomFloat(1, 1, 10),
            "Movie_Description" => $this->faker->paragraph(),
            "Movie_Trailer" => $this->faker->url(),
            "Movie_link" => $this->faker->url(),
            'Movie_Image' => 'Movie/Upload/Images/1754567731_68949433108ec.jpeg',
        ];
    }
}
