<?php

namespace Database\Factories;

use App\Enums\InventoryState;
use App\Enums\TradeType;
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
        $states = array_values(InventoryState::asArray());

        return [
            'medicine_id' => Medicine::all()->random()->id,
            'user_id' => User::all()->random()->id,
            'purchase_price' => $this->faker->numberBetween(1, 19),
            'quantity' => $this->faker->numberBetween(5, 100),
            'trade_type' => $this->faker->randomElement($tradeTypes),
            'purchase_date' => $this->faker->date,
            'state' => $this->faker->randomElement($states)
        ];
    }
}
