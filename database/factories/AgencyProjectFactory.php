<?php

namespace Database\Factories;

use App\Enums\ModeOfPayment;
use App\Enums\ProjectState;
use App\Models\Agency;
use App\Models\AgencyProject;
use Illuminate\Database\Eloquent\Factories\Factory;

class AgencyProjectFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AgencyProject::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $modes = array_values(ModeOfPayment::asArray());
        $states = array_values(ProjectState::asArray());

        return [
            'agency_id' => Agency::all()->random()->id,
            'name' => $this->faker->unique()->text(16),
            'contact_person' => $this->faker->unique()->name,
            'contact_number' => $this->faker->unique()->phoneNumber,
            'estimated_budget' => $this->faker->numberBetween(1000, 100000),
            'mode_of_payment' => $this->faker->randomElement($modes),
            'project_activity' => $this->faker->sentences(2, true),
            'state' => $this->faker->randomElement($states),
            'due_date' => $this->faker->date
        ];
    }
}
