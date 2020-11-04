<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Lot;
use Illuminate\Database\Seeder;

class InventoryLotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (Inventory::all() as $inventories) {
            $lots = Lot::inRandomOrder()->take(rand(1,3))->pluck('id');
            $inventories->lots()->attach($lots);
        }
    }
}
