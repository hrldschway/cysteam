<?php

namespace Database\Seeders;

use App\Models\SupplierItem;
use Illuminate\Database\Seeder;

class SupplierItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SupplierItem::factory()->times(20)->create();
    }
}
