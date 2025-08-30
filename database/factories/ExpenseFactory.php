<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Department;
use App\Models\Expense;

class ExpenseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Expense::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'amount' => fake()->randomFloat(0, 0, 9999999999.),
            'description' => fake()->text(),
            'expense_type' => fake()->randomElement(["office_cost","medical","annually","wages"]),
            'expense_status' => fake()->randomElement(["paid","unpaid"]),
            'department_id' => Department::factory(),
        ];
    }
}
