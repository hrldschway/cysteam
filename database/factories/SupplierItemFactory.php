<?php

namespace Database\Factories;

use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\SupplierItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SupplierItem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'price' => $this->faker->numberBetween(1000, 100000),
            'remarks' => $this->faker->sentences(2, true),
            'supplier_id' => Supplier::all()->random()->id,
            'medicine_id' => Medicine::all()->random()->id
        ];
    }
}
