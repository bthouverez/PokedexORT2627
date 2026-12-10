<?php

namespace Database\Factories;

use App\Models\Pokemon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pokemon>
 */
class PokemonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $id = fake()->numberBetween(1, 151);
        $padId = str_pad($id, 3, "0", STR_PAD_LEFT);
        return [
            'height' => fake()->randomFloat(1, 0.1, 5),
            'weight' =>  fake()->randomFloat(2, 0.5, 800),
            //'image' => fake()->imageUrl(360, 360, 'animals', true, 'cats'),

            'life' =>  fake()->numberBetween(10, 500),
            'genre' =>  fake()->numberBetween(0, 1),
            'captured_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'level' =>   fake()->numberBetween(1, 100),
            'is_shiny' => fake()->numberBetween(0, 1),
            'trainer_id' =>  fake()->numberBetween(1, 13),
            'pokedex_id' =>  $id,
            'image' => 'https://www.serebii.net/pokemon/art/'.$padId.'.png'

        ];
    }
}
