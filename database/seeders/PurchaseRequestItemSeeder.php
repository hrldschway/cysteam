<?php

namespace Database\Seeders;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequestItem;
use Illuminate\Database\Seeder;

class PurchaseRequestItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PurchaseRequestItem::factory()->times(20)->create();
    }
}
