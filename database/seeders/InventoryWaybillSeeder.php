<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Waybill;
use Illuminate\Database\Seeder;

class InventoryWaybillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach(Inventory::all() as $inventories) {
            $waybill = Waybill::inRandomOrder()->take(rand(1,3))->pluck('id');
            $inventories->waybills()->attach($waybill);
        }
    }
}
