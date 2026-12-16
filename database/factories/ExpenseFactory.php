<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Expense;
use App\Models\House;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        $payer = User::factory();

        return [
            'house_id' => House::factory(),
            'category_id' => Category::factory(),
            'paid_by' => $payer,
            'created_by' => $payer,
            'title' => fake()->words(2, true),
            'amount' => fake()->numberBetween(10, 300) * 1000,
            'expense_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'split_type' => 'equal',
        ];
    }
}
