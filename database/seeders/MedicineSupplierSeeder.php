<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MedicineSupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach(Supplier::all() as $suppliers) {
            $medicines = Medicine::inRandomOrder()->take(rand(1,3))->pluck('id');
            $suppliers->medicines()->attach($medicines);
        }
    }
}
