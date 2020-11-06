<?php

namespace Database\Factories;

use App\Enums\ModeOfPayment;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $modes = array_values(ModeOfPayment::asArray());    

        return [
            'personnel_name' => $this->faker->unique()->name,
            'company' => $this->faker->company,
            'details' => $this->faker->sentences(2, true),
            'address' => $this->faker->address,
            'contact_number' => $this->faker->phoneNumber,
            'email' => $this->faker->companyEmail,
            'mode_of_payment' => $this->faker->randomElement($modes),
            'credit_limit' => $this->faker->numberBetween(10000, 100000),
        ];
    }
}
