<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\ExpenseCategory;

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
     *
     * @return array
     */
    public function definition()
    {

        $expense_category = array_values(ExpenseCategory::asArray());

        return [
            'user_id' => User::all()->random()->id,
            'expense_category' => $this->faker->randomElement($expense_category),
            'particulars' => $this->faker->sentence(3, true),
            'reference' => $this->faker->sentence(1, true),
            'payee' => $this->faker->unique()->name,
            'amount' => $this->faker->numberBetween(500, 100000),
            'date_expense' => $this->faker->date
        ];
    }
}
