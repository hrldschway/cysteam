<?php

namespace Database\Factories;

use App\Enums\CostingMethod;
use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Medicine::class;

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
            'item_price' => $this->faker->numberBetween(100, 10000),
            'costing_method' => $this->faker->randomElement($method),
            'is_prescribed' => $this->faker->boolean,
        ];
    }
}
