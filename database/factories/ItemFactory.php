<?php

namespace Database\Factories;

use App\Enums\CostingMethod;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $method = array_values(CostingMethod::asArray());

        return [
            'name' => $this->faker->unique()->word,
            'generic_name' => $this->faker->unique()->words(3, true),
            'effects' => $this->faker->sentences(2, true),
            'price' => $this->faker->numberBetween(20, 30),
            'costing_method' => $this->faker->randomElement($method),
            'is_prescribed' => $this->faker->boolean,
        ];
    }
}
