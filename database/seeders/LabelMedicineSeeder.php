<?php

namespace Database\Seeders;

use App\Models\Label;
use App\Models\Item;
use Illuminate\Database\Seeder;

class LabelMedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach(Item::all() as $items) {
            $labels = Label::inRandomOrder()->take(rand(1,3))->pluck('id');
            $items->labels()->attach($labels);
        }
    }
}
