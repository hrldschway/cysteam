<?php

namespace Database\Factories;

use App\Enums\ModeOfPayment;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SupplierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Supplier::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $modeOfPayments = array_values(ModeOfPayment::asArray());

        return [
            'name' => $this->faker->unique()->name,
            'email' => $this->faker->unique()->email,
            'address' => $this->faker->address,
            'contacts' => $this->faker->phoneNumber,
            'mode_of_payment' => $this->faker->randomElement($modeOfPayments),
        ];
    }
}
