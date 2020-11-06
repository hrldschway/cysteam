<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Shelve;
use Illuminate\Database\Seeder;

class InventoryShelveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach(Inventory::all() as $inventories) {
            $shelves = Shelve::inRandomOrder()->take(rand(1,3))->pluck('id');
            $inventories->shelves()->attach($shelves);
        }
    }
}
