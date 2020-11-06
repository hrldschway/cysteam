<?php

namespace Database\Factories;

use App\Enums\PurchaseOrderItemState;
use App\Models\Medicine;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PurchaseOrderItem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $purchaseOrderItemStates = array_values(PurchaseOrderItemState::asArray());

        return [
            'purchase_order_id' => PurchaseOrder::all()->random()->id,
            'medicine_id' => Medicine::all()->random()->id,
            'quantity' => $this->faker->randomNumber(3, false),
            'price' => $this->faker->numberBetween(1000, 100000),
            'state' => $this->faker->randomElement($purchaseOrderItemStates),
        ];
    }
}
