<?php

namespace Database\Factories;

use App\Models\Shelve;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShelveFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Shelve::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->unique()->numerify('SHELVE ###')
        ];
    }
}
