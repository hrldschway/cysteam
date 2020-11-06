<?php

namespace Database\Factories;

use App\Models\Medicine;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseRequestItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PurchaseRequestItem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'purchase_request_id' => PurchaseRequest::all()->random()->id,
            'medicine_id' => Medicine::all()->random()->id,
            'supplier_id' => Supplier::all()->random()->id,
            'quantity' => $this->faker->randomNumber(3, false),
            'price' => $this->faker->numberBetween(1000, 100000)
        ];
    }
}
