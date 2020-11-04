<?php

namespace Database\Factories;

use App\Enums\ModeOfPayment;
use App\Enums\Waybill as EnumsWaybill;
use App\Models\Waybill;
use Illuminate\Database\Eloquent\Factories\Factory;

class WaybillFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Waybill::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $locations = array_values(EnumsWaybill::asArray());
        $modeOfPayments = array_values(ModeOfPayment::asArray());

        return [
            'transaction_number' => $this->faker->unique()->numerify('TRANS ###'),
            'voy_no' => $this->faker->unique()->numerify('VOY ###'),
            'carrier' => $this->faker->company,
            'shipper' => $this->faker->name,
            'consignee' => $this->faker->name,
            'origin' => $this->faker->randomElement($locations),
            'destination' => $this->faker->randomElement($locations),
            'mode_of_payment' => $this->faker->randomElement($modeOfPayments),
            'shipped_date' => $this->faker->date,
            'received_date' => $this->faker->date
        ];
    }
}
