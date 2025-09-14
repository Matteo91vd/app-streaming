<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array // solo film premium
    {
        $title = fake()->sentence(3, false); // titolo film fake

        return [
            'title' => $title,
            'type' => 'film',
            'genre' => [fake()->randomElement(['Horror', 'Commedia', 'Drammatico', 'Thriller'])],
            'year' => fake()->numberBetween(1980, 2025),
            'director' => fake()->name(),
            'description' => fake()->paragraphs(3, true),
            'poster_image' => fake()->imageUrl(300, 450, 'movies'),
            'backdrop_image' => fake()->imageUrl(1920, 1080, 'movies'),
            'rating' => fake()->randomFloat(1, 1.0, 5.0),
            'duration' => fake()->numberBetween(90, 180),
            'price' => fake()->randomFloat(2, 2.99, 4.99),
            'is_premium' => true,
            'is_free' => false,
            'trailer_url' => fake()->url(),
            'categories' => [fake()->randomElement(['Sci-fi', 'Animazione', 'Romantico', 'Azione', 'Comico'])],
            'slug' => Str::slug($title)
        ];
    }

    /**
     * Create a free film.
     */
    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_free' => true,
            'is_premium' => false,
            'price' => 0.00,
        ]);
    }
}
