<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\MedicalInfo;
use App\Models\Patient;
use App\Models\User;

class MedicalInfoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MedicalInfo::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'height' => fake()->randomFloat(0, 0, 9999999999.),
            'weight' => fake()->randomFloat(0, 0, 9999999999.),
            'blood_type' => fake()->randomElement(["A+","A-","B+","B-","AB+","AB-","O+","O-"]),
            'allergies' => fake()->text(),
            'chronic_diseases' => fake()->text(),
            'medications' => fake()->text(),
            'surgeries' => fake()->text(),
            'family_history' => fake()->text(),
            'patient_id' => Patient::factory(),
            'user_id' => User::factory(),
        ];
    }
}
