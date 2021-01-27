<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ItemSupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach(Supplier::all() as $suppliers) {
            $items = Item::inRandomOrder()->take(rand(1,3))->pluck('id');
            $suppliers->items()->attach($items);
        }
    }
}
