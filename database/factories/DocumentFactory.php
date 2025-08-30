<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Document;
use App\Models\Patient;
use App\Models\User;

class DocumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Document::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'type' => fake()->word(),
            'status' => fake()->randomElement(["open","closed"]),
            'description' => fake()->text(),
            'stomatology_plan_a' => fake()->text(),
            'stomatology_plan_b' => fake()->text(),
            'stomatology_plan_c' => fake()->text(),
            'stomatology_plan_d' => fake()->text(),
            'patient_id' => Patient::factory(),
            'user_id' => User::factory(),
        ];
    }
}
