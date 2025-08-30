<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Document;
use App\Models\Payment;

class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'amount' => fake()->randomFloat(0, 0, 9999999999.),
            'date' => fake()->date(),
            'time' => fake()->time(),
            'description' => fake()->text(),
            'payment_type' => fake()->randomElement(["cash","check","bank_transfer"]),
            'payment_status' => fake()->randomElement(["paid","unpaid"]),
            'document_id' => Document::factory(),
        ];
    }
}
