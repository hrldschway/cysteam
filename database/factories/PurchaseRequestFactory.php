<?php

namespace Database\Factories;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseRequestFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PurchaseRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $purchaseRequestState = array_values(PurchaseRequestState::asArray());

        return [
            'name' => $this->faker->sentence(3, true),
            'description' => $this->faker->sentences(2, true),
            'state' => $this->faker->randomElement($purchaseRequestState)
        ];
    }
}
