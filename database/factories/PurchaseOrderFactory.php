<?php

namespace Database\Factories;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PurchaseOrder::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $purchaseOrderStates = array_values(PurchaseOrderState::asArray());

        return [
            'name' => $this->faker->sentence(3, true),
            'description' => $this->faker->sentences(2, true),
            'state' => $this->faker->randomElement($purchaseOrderStates),
            'purchase_request_id' => PurchaseRequest::all()->random()->id,
            'supplier_id' => Supplier::all()->random()->id,
        ];
    }
}
