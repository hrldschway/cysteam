<?php

namespace Database\Seeders;

use App\Models\Label;
use App\Models\Medicine;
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
        foreach(Medicine::all() as $medicines) {
            $labels = Label::inRandomOrder()->take(rand(1,3))->pluck('id');
            $medicines->labels()->attach($labels);
        }
    }
}
