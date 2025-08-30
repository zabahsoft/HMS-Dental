<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Drug;
use App\Models\DrugStockTransaction;

class DrugStockTransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DrugStockTransaction::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'quantity' => fake()->numberBetween(-10000, 10000),
            'type' => fake()->randomElement(["in","out"]),
            'description' => fake()->text(),
            'drug_id' => Drug::factory(),
        ];
    }
}
