<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            WaybillSeeder::class,
            SupplierSeeder::class,
            ShelveSeeder::class,
            MunicipalitySeeder::class,
            MedicineSeeder::class,
            MedicineSupplierSeeder::class,
            ManufacturerSeeder::class,
            ManufacturerMedicineSeeder::class,
            LotSeeder::class,
            LabelSeeder::class,
            LabelMedicineSeeder::class,
            InventorySeeder::class,
            InventoryWaybillSeeder::class,
            InventoryShelveSeeder::class,
            InventoryLotSeeder::class,
            ExpenseSeeder::class,
            CustomerSeeder::class,
            AgencySeeder::class,
            AgencyProjectSeeder::class,
        ]);
    }
}
