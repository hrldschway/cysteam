<?php

namespace Database\Seeders;

use App\Models\SupplierItem;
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
            PackageSeeder::class,
            MunicipalitySeeder::class,
            MedicineSeeder::class,
            MedicineSupplierSeeder::class,
            SupplierItemSeeder::class,
            PurchaseRequestSeeder::class,
            PurchaseRequestItemSeeder::class,
            PurchaseOrderSeeder::class,
            PurchaseOrderItemSeeder::class,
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
