<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        return [
            'user_id' => User::all()->random()->id,
            'operating_expense' => $this->faker->sentence(3, true),
            'payee' => $this->faker->unique()->name,
            'amount' => $this->faker->numberBetween(500, 100000),
            'date_expense' => $this->faker->date
        ];
    }
}
