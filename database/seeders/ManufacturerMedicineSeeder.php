<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ManufacturerMedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach(Manufacturer::all() as $manufacturers) {
            $items = Item::inRandomOrder()->take(rand(1,3))->pluck('id');
            $manufacturers->items()->attach($items);
        }
    }
}
