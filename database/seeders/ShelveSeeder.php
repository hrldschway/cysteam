<?php

namespace Database\Seeders;

use App\Models\Shelve;
use Illuminate\Database\Seeder;

class ShelveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Shelve::factory()->times(20)->create();
    }
}
