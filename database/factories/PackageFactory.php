<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\Waybill;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Package::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'type' => $this->faker->word,
            'quantity' => $this->faker->numberBetween(100, 1000),
            'measurement' => $this->faker->numberBetween(10, 500),
            'description' => $this->faker->sentences(2, true),
            'remarks' => $this->faker->sentences(2, true),
            'waybill_id' => Waybill::all()->random()->id
        ];
    }
}
