<?php

namespace Database\Seeders;

use App\Models\Waybill;
use Illuminate\Database\Seeder;

class WaybillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Waybill::factory()->times(20)->create();
    }
}
