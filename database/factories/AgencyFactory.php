<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Municipality;
use Illuminate\Database\Eloquent\Factories\Factory;

class AgencyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Agency::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'municipality_id' => Municipality::all()->random()->id,
            'name' => $this->faker->unique()->company,
            'address' => $this->faker->unique()->address
        ];
    }
}
