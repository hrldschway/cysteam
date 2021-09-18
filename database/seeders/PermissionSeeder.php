<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'user_create',
            'user_edit',
            'user_show',
            'user_delete',
            'user_access',
            'brand_create',
            'brand_edit',
            'brand_show',
            'brand_delete',
            'brand_access',
            'categories_create',
            'categories_edit',
            'categories_show',
            'categories_delete',
            'categories_access',
            'company_details_create',
            'company_details_edit',
            'company_details_delete',
            'company_details_access',
            'items_create',
            'items_edit',
            'items_show',
            'items_delete',
            'items_access',
            'manufacturers_create',
            'manufacturers_edit',
            'manufacturers_show',
            'manufacturers_delete',
            'manufacturers_access',
            'sections_create',
            'sections_edit',
            'sections_show',
            'sections_delete',
            'sections_access',
            'ending_inventories_create',
            'ending_inventories_edit',
            'ending_inventories_show',
            'ending_inventories_delete',
            'ending_inventories_access',
            'general_inventories_access',
            'inventories_create',
            'inventories_edit',
            'inventories_show',
            'inventories_delete',
            'inventories_access',
            'inventory_valuation_access',
            'truckings_create',
            'truckings_edit',
            'truckings_show',
            'truckings_delete',
            'truckings_access',
            'shelves_create',
            'shelves_edit',
            'shelves_show',
            'shelves_delete',
            'shelves_access',
            'customers_create',
            'customers_edit',
            'customers_show',
            'customers_delete',
            'customers_access',
            'customer_categories_create',
            'customer_categories_edit',
            'customer_categories_show',
            'customer_categories_delete',
            'customer_categories_access',
            // 'municipalities_create',
            // 'municipalities_edit',
            // 'municipalities_show',
            // 'municipalities_delete',
            // 'municipalities_access',
            // 'barangays_create',
            // 'barangays_edit',
            // 'barangays_show',
            // 'barangays_delete',
            // 'barangays_access',
            // 'sizes_create',
            // 'sizes_edit',
            // 'sizes_show',
            // 'sizes_delete',
            // 'sizes_access',
            // 'pricings_create',
            // 'pricings_edit',
            // 'pricings_show',
            // 'pricings_delete',
            // 'pricings_access',
            // 'pricing_items_create',
            // 'pricing_items_edit',
            // 'pricing_items_show',
            // 'pricing_items_delete',
            // 'pricing_items_access',
            // 'suppliers_create',
            // 'suppliers_edit',
            // 'suppliers_show',
            // 'suppliers_delete',
            // 'suppliers_access',
            // 'lots_create',
            // 'lots_edit',
            // 'lots_show',
            // 'lots_delete',
            // 'lots_access',
            // 'supplier_items_create',
            // 'supplier_items_edit',
            // 'supplier_items_show',
            // 'supplier_items_delete',
            // 'supplier_items_access',
            // 'supplier_item_discounts_create',
            // 'supplier_item_discounts_edit',
            // 'supplier_item_discounts_show',
            // 'supplier_item_discounts_delete',
            // 'supplier_item_discounts_access',
            // 'purchase_requests_create',
            // 'purchase_requests_edit',
            // 'purchase_requests_show',
            // 'purchase_requests_delete',
            // 'purchase_requests_access',
            // 'purchase_request_items_create',
            // 'purchase_request_items_edit',
            // 'purchase_request_items_show',
            // 'purchase_request_items_delete',
            // 'purchase_request_items_access',
            // 'purchase_orders_create',
            // 'purchase_orders_edit',
            // 'purchase_orders_show',
            // 'purchase_orders_delete',
            // 'purchase_orders_access',
            // 'purchase_order_items_create',
            // 'purchase_order_items_edit',
            // 'purchase_order_items_show',
            // 'purchase_order_items_delete',
            // 'purchase_order_items_access',
            // 'labels_create',
            // 'labels_edit',
            // 'labels_show',
            // 'labels_delete',
            // 'labels_access',
            // 'waybills_create',
            // 'waybills_edit',
            // 'waybills_show',
            // 'waybills_delete',
            // 'waybills_access',
            // 'packages_create',
            // 'packages_edit',
            // 'packages_show',
            // 'packages_delete',
            // 'packages_access',
            // 'expenses_create',
            // 'expenses_edit',
            // 'expenses_show',
            // 'expenses_delete',
            // 'expenses_access',
            // 'stock_adjustments_create',
            // 'stock_adjustments_access',
            // 'warehouses_create',
            // 'warehouses_edit',
            // 'warehouses_show',
            // 'warehouses_delete',
            // 'warehouses_access',
            // 'debts_create',
            // 'debts_edit',
            // 'debts_show',
            // 'debts_delete',
            // 'debts_access',
            // 'payments_create',
            // 'expired_inventories_show',
            // 'expired_inventories_access',
            // 'chart_of_accounts_create',
            // 'chart_of_accounts_edit',
            // 'chart_of_accounts_show',
            // 'chart_of_accounts_delete',
            // 'chart_of_accounts_access',
            // 'trucking_items_create',
            // 'trucking_items_edit',
            // 'trucking_items_show',
            // 'trucking_items_delete',
            // 'trucking_items_access',
            // 'supplier_discounts_create',
            // 'supplier_discounts_edit',
            // 'supplier_discounts_show',
            // 'supplier_discounts_delete',
            // 'supplier_discounts_access',
        ];

        foreach ($permissions as $permission)   {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }

        // gets all permissions via Gate::before rule; see AuthServiceProvider
        Role::firstOrCreate(['name' => 'Super Admin']);

        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $cashier = Role::firstOrCreate(['name' => 'Cashier']);
        $purchaser = Role::firstOrCreate(['name' => 'Purchaser']);
        $accountant = Role::firstOrCreate(['name' => 'Accountant']);

        $managerPermissions = [
            'brand_create',
            'brand_edit',
            'brand_show',
            'brand_access',
            'categories_create',
            'categories_edit',
            'categories_show',
            'categories_access',
            'company_details_create',
            'company_details_edit',
            'company_details_delete',
            'company_details_access',
            'items_create',
            'items_edit',
            'items_show',
            'items_access',
            'manufacturers_create',
            'manufacturers_edit',
            'manufacturers_show',
            'manufacturers_access',
            'sections_create',
            'sections_edit',
            'sections_show',
            'sections_access',
            'ending_inventories_create',
            'ending_inventories_edit',
            'ending_inventories_show',
            'ending_inventories_access',
            'inventories_create',
            'inventories_edit',
            'inventories_show',
            'inventories_access',
            'inventory_valuation_access',
            'truckings_create',
            'truckings_edit',
            'truckings_show',
            'truckings_access',
            'customers_create',
            'customers_edit',
            'customers_show',
            'customers_access',
            'shelves_create',
            'shelves_edit',
            'shelves_show',
            'shelves_access',
            'customer_categories_create',
            'customer_categories_edit',
            'customer_categories_show',
            'customer_categories_access',
        ];

        foreach ($managerPermissions as $permission)   {
            $manager->givePermissionTo($permission);
        }

        $adminPermissions = [
            'brand_create',
            'brand_edit',
            'brand_show',
            'brand_access',
            'categories_create',
            'categories_edit',
            'categories_show',
            'categories_access',
            'items_create',
            'items_edit',
            'items_show',
            'items_access',
            'manufacturers_create',
            'manufacturers_edit',
            'manufacturers_show',
            'manufacturers_delete',
            'manufacturers_access',
            'sections_create',
            'sections_edit',
            'sections_show',
            'sections_access',
            'ending_inventories_create',
            'ending_inventories_edit',
            'ending_inventories_show',
            'ending_inventories_access',
            'inventories_create',
            'inventories_edit',
            'inventories_show',
            'inventories_access',
            'inventory_valuation_access',
            'truckings_create',
            'truckings_edit',
            'truckings_show',
            'truckings_access',
            'customers_create',
            'customers_edit',
            'customers_show',
            'customers_access',
            'shelves_create',
            'shelves_edit',
            'shelves_show',
            'shelves_access',
            'customer_categories_create',
            'customer_categories_edit',
            'customer_categories_show',
            'customer_categories_access',
        ];

        foreach ($adminPermissions as $permission)   {
            $admin->givePermissionTo($permission);
        }

        $purchaserPermissions = [
            'categories_create',
            'categories_edit',
            'categories_show',
            'categories_access',
            'items_create',
            'items_edit',
            'items_show',
            'items_access',
            'manufacturers_create',
            'manufacturers_edit',
            'manufacturers_show',
            'manufacturers_delete',
            'manufacturers_access',
            'ending_inventories_create',
            'ending_inventories_edit',
            'ending_inventories_show',
            'ending_inventories_access',
            'inventories_create',
            'inventories_edit',
            'inventories_show',
            'inventories_access',
            'inventory_valuation_access',
        ];

        foreach ($purchaserPermissions as $permission)   {
            $purchaser->givePermissionTo($permission);
        }

        $accountantPermissions = [
            'inventory_valuation_access',
        ];

        foreach ($accountantPermissions as $permission) {
            $accountant->givePermissionTo($permission);
        }
        
        $cashierPermissions = [
            'truckings_create',
            'truckings_edit',
            'truckings_show',
            'truckings_access',
            'customers_create',
            'customers_edit',
            'customers_show',
            'customers_access',
            'customer_categories_create',
            'customer_categories_edit',
            'customer_categories_show',
            'customer_categories_access',
        ];

        foreach ($cashierPermissions as $permission) {
            $accountant->givePermissionTo($permission);
        }

        $gereralInventoriesAccess = Permission::findByName('general_inventories_access');

        $gereralInventoriesAccess->syncRoles([$manager, $admin, $purchaser, $cashier]);
    }
}
