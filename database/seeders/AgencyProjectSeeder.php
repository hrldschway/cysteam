<?php

namespace Database\Seeders;

use App\Models\AgencyProject;
use Illuminate\Database\Seeder;

class AgencyProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AgencyProject::factory()->times(20)->create();
    }
}
