<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Prescription;
use App\Models\PrescriptionItem;

class PrescriptionItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PrescriptionItem::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'medication_name' => fake()->word(),
            'dosage' => fake()->word(),
            'quantity' => fake()->numberBetween(-10000, 10000),
            'frequency' => fake()->word(),
            'duration' => fake()->word(),
            'instructions' => fake()->text(),
            'prescription_id' => Prescription::factory(),
        ];
    }
}
