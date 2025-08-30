<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Appointment;
use App\Models\Document;

class AppointmentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Appointment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'time' => fake()->dateTime(),
            'status' => fake()->randomElement(["scheduled","completed","canceled"]),
            'description' => fake()->text(),
            'document_id' => Document::factory(),
        ];
    }
}
