<?php

namespace Database\Factories;

use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Inventory::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $tradeTypes = array_values(TradeType::asArray());
        $wareHouses = array_values(Warehouse::asArray());
        $states = array_values(InventoryState::asArray());

        return [
            'medicine_id' => Medicine::all()->random()->id,
            'user_id' => User::all()->random()->id,
            'purchase_price' => $this->faker->numberBetween(100, 10000),
            'cost_price' => $this->faker->numberBetween(100, 10000),
            'quantity' => $this->faker->numberBetween(100, 1000),
            'trade_type' => $this->faker->randomElement($tradeTypes),
            'warehouse' => $this->faker->randomElement($wareHouses),
            'purchase_date' => $this->faker->date,
            'state' => $this->faker->randomElement($states)
        ];
    }
}
