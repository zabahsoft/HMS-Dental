<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Patient;

class PatientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Patient::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'age' => fake()->numberBetween(-10000, 10000),
            'nid' => fake()->word(),
            'father_name' => fake()->word(),
            'material_status' => fake()->randomElement(["married","single","divorced","widowed"]),
            'husband_name' => fake()->word(),
            'phone_number' => fake()->phoneNumber(),
            'secondary_phone_number' => fake()->word(),
            'address' => fake()->word(),
            'secondary_address' => fake()->word(),
            'profile' => fake()->word(),
            'voice' => fake()->word(),
            'sex' => fake()->randomElement(["male","female"]),
            'interducer' => fake()->word(),
            'email' => fake()->safeEmail(),
        ];
    }
}
