<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Drug;

class DrugFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Drug::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'cost_price' => fake()->randomFloat(0, 0, 9999999999.),
            'manufacturer' => fake()->word(),
            'expiration_date' => fake()->date(),
            'description' => fake()->text(),
            'dosage' => fake()->word(),
            'side_effects' => fake()->text(),
            'media' => fake()->word(),
        ];
    }
}
