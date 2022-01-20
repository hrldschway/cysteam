<?php

namespace App\Providers;

use App\Models\AccountTitle;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\Announcement;
use App\Models\AppDiscount;
use App\Models\BadOrder;
use App\Models\BadOrderItem;
use App\Models\Barangay;
use App\Models\BatchDelivery;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ChartOfAccount;
use App\Models\Claim;
use App\Models\ClaimType;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\DateTimeRecord;
use App\Models\Debt;
use App\Models\Deduction;
use App\Models\Delivery;
use App\Models\Department;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeBenefitType;
use App\Models\EmployeeJob;
use App\Models\EmployeeRate;
use App\Models\EmployeeShift;
use App\Models\EmployeeShiftHoliday;
use App\Models\EndingInventory;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use App\Models\ExpiredInventory;
use App\Models\FloatingInventory;
use App\Models\GeneralInventory;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\InventoryCountDiscrepancy;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use App\Models\Lot;
use App\Models\Manufacturer;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use App\Models\Label;
use App\Models\Modifier;
use App\Models\ModifierItem;
use App\Models\Municipality;
use App\Models\Package;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\Payment;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchasePlanning;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Reason;
use App\Models\Receipt;
use App\Models\ReceiptEntry;
use App\Models\Section;
use App\Models\Shelve;
use App\Models\Size;
use App\Models\StockAdjustment;
use App\Models\Supplier;
use App\Models\SupplierDiscount;
use App\Models\SupplierItem;
use App\Models\SupplierItemDiscount;
use App\Models\Table;
use App\Models\Team;
use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Models\User;
use App\Models\Variant;
use App\Models\Warehouse;
use App\Models\Waybill;
use App\Policies\AccountTitlePolicy;
use App\Policies\AdjustmentPolicy;
use App\Policies\AdjustmentRequestItemPolicy;
use App\Policies\AdjustmentRequestPolicy;
use App\Policies\AnnouncementPolicy;
use App\Policies\AppDiscountPolicy;
use App\Policies\BadOrderItemPolicy;
use App\Policies\BadOrderPolicy;
use App\Policies\BarangayPolicy;
use App\Policies\BatchDeliveryPolicy;
use App\Policies\BookingItemPolicy;
use App\Policies\BookingPolicy;
use App\Policies\CartItemPolicy;
use App\Policies\CartPolicy;
use App\Policies\ChartOfAccountPolicy;
use App\Policies\ClaimPolicy;
use App\Policies\ClaimTypePolicy;
use App\Policies\CustomerCategoryPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DateTimeRecordPolicy;
use App\Policies\DebtPolicy;
use App\Policies\DeductionPolicy;
use App\Policies\DeliveryPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\DisbursementPolicy;
use App\Policies\EmployeeBenefitPolicy;
use App\Policies\EmployeeBenefitTypePolicy;
use App\Policies\EmployeeJobPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\EmployeeRatePolicy;
use App\Policies\EmployeeShiftHolidayPolicy;
use App\Policies\EmployeeShiftPolicy;
use App\Policies\EndingInventoryPolicy;
use App\Policies\ExpenseDistributionPolicy;
use App\Policies\ExpensePolicy;
use App\Policies\ExpiredInventoryPolicy;
use App\Policies\FloatingInventoryPolicy;
use App\Policies\GeneralInventoryPolicy;
use App\Policies\InventoryAdjustmentPolicy;
use App\Policies\InventoryCountDiscrepancyPolicy;
use App\Policies\InventoryPolicy;
use App\Policies\InventoryWithdrawalItemPolicy;
use App\Policies\InventoryWithdrawalPolicy;
use App\Policies\ItemIngredientPolicy;
use App\Policies\ItemPolicy;
use App\Policies\ItemVariantPolicy;
use App\Policies\LabelPolicy;
use App\Policies\LotPolicy;
use App\Policies\ManufacturerPolicy;
use App\Policies\ModifierItemPolicy;
use App\Policies\ModifierPolicy;
use App\Policies\MunicipalityPolicy;
use App\Policies\PackagePolicy;
use App\Policies\PayablePolicy;
use App\Policies\PayableTransactionPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PayrollPolicy;
use App\Policies\PayslipPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\PettyCashDisbursementPolicy;
use App\Policies\PettyCashPolicy;
use App\Policies\PurchaseOrderItemPolicy;
use App\Policies\PurchaseOrderPolicy;
use App\Policies\PurchasePlanningPolicy;
use App\Policies\PurchaseRequestItemPolicy;
use App\Policies\PurchaseRequestPolicy;
use App\Policies\ReasonPolicy;
use App\Policies\ReceiptEntryPolicy;
use App\Policies\ReceiptPolicy;
use App\Policies\RolePolicy;
use App\Policies\SectionPolicy;
use App\Policies\ShelvePolicy;
use App\Policies\SizePolicy;
use App\Policies\StockAdjustmentPolicy;
use App\Policies\SupplierDiscountPolicy;
use App\Policies\SupplierItemDiscountPolicy;
use App\Policies\SupplierItemPolicy;
use App\Policies\SupplierPolicy;
use App\Policies\TablePolicy;
use App\Policies\TeamPolicy;
use App\Policies\TruckingItemPolicy;
use App\Policies\TruckingPolicy;
use App\Policies\UserPolicy;
use App\Policies\VariantPolicy;
use App\Policies\WarehousePolicy;
use App\Policies\WaybillPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        AccountTitle::class => AccountTitlePolicy::class,
        Adjustment::class => AdjustmentPolicy::class,
        AdjustmentRequest::class => AdjustmentRequestPolicy::class,
        AdjustmentRequestItem::class => AdjustmentRequestItemPolicy::class,
        Announcement::class => AnnouncementPolicy::class,
        AppDiscount::class => AppDiscountPolicy::class,
        BadOrder::class => BadOrderPolicy::class,
        BadOrderItem::class => BadOrderItemPolicy::class,
        Barangay::class => BarangayPolicy::class,
        BatchDelivery::class => BatchDeliveryPolicy::class,
        Booking::class => BookingPolicy::class,
        BookingItem::class => BookingItemPolicy::class,
        Cart::class => CartPolicy::class,
        CartItem::class => CartItemPolicy::class,
        ChartOfAccount::class => ChartOfAccountPolicy::class,
        Claim::class => ClaimPolicy::class,
        ClaimType::class => ClaimTypePolicy::class,
        Customer::class => CustomerPolicy::class,
        CustomerCategory::class => CustomerCategoryPolicy::class,
        DateTimeRecord::class => DateTimeRecordPolicy::class,
        Debt::class => DebtPolicy::class,
        Deduction::class => DeductionPolicy::class,
        Delivery::class => DeliveryPolicy::class,
        Department::class => DepartmentPolicy::class,
        Disbursement::class => DisbursementPolicy::class,
        Employee::class => EmployeePolicy::class,
        EmployeeBenefit::class => EmployeeBenefitPolicy::class,
        EmployeeBenefitType::class => EmployeeBenefitTypePolicy::class,
        EmployeeJob::class => EmployeeJobPolicy::class,
        EmployeeRate::class => EmployeeRatePolicy::class,
        EmployeeShift::class => EmployeeShiftPolicy::class,
        EmployeeShiftHoliday::class => EmployeeShiftHolidayPolicy::class,
        EndingInventory::class => EndingInventoryPolicy::class,
        Expense::class => ExpensePolicy::class,
        ExpenseDistribution::class => ExpenseDistributionPolicy::class,
        ExpiredInventory::class => ExpiredInventoryPolicy::class,
        FloatingInventory::class => FloatingInventoryPolicy::class,
        GeneralInventory::class => GeneralInventoryPolicy::class,
        Inventory::class => InventoryPolicy::class,
        InventoryAdjustment::class => InventoryAdjustmentPolicy::class,
        InventoryCountDiscrepancy::class => InventoryCountDiscrepancyPolicy::class,
        InventoryWithdrawal::class => InventoryWithdrawalPolicy::class,
        InventoryWithdrawalItem::class => InventoryWithdrawalItemPolicy::class,
        Item::class => ItemPolicy::class,
        ItemIngredient::class => ItemIngredientPolicy::class,
        ItemVariant::class => ItemVariantPolicy::class,
        Label::class => LabelPolicy::class,
        Lot::class => LotPolicy::class,
        Manufacturer::class => ManufacturerPolicy::class,
        Modifier::class => ModifierPolicy::class,
        ModifierItem::class => ModifierItemPolicy::class,
        Municipality::class => MunicipalityPolicy::class,
        Package::class => PackagePolicy::class,
        Payable::class => PayablePolicy::class,
        PayableTransaction::class => PayableTransactionPolicy::class,
        Payment::class => PaymentPolicy::class,
        Payroll::class => PayrollPolicy::class,
        Payslip::class => PayslipPolicy::class,
        Permission::class => PermissionPolicy::class,
        PettyCash::class => PettyCashPolicy::class,
        PettyCashDisbursement::class => PettyCashDisbursementPolicy::class,
        PurchasePlanning::class => PurchasePlanningPolicy::class,
        PurchaseOrder::class => PurchaseOrderPolicy::class,
        PurchaseOrderItem::class => PurchaseOrderItemPolicy::class,
        PurchaseRequest::class => PurchaseRequestPolicy::class,
        PurchaseRequestItem::class => PurchaseRequestItemPolicy::class,
        Reason::class => ReasonPolicy::class,
        Receipt::class => ReceiptPolicy::class,
        ReceiptEntry::class => ReceiptEntryPolicy::class,
        Role::class => RolePolicy::class,
        Section::class => SectionPolicy::class,
        Shelve::class => ShelvePolicy::class,
        Size::class => SizePolicy::class,
        StockAdjustment::class => StockAdjustmentPolicy::class,
        Supplier::class => SupplierPolicy::class,
        SupplierDiscount::class => SupplierDiscountPolicy::class,
        SupplierItem::class => SupplierItemPolicy::class,
        Table::class => TablePolicy::class,
        Team::class => TeamPolicy::class,
        SupplierItemDiscount::class => SupplierItemDiscountPolicy::class,
        Trucking::class => TruckingPolicy::class,
        TruckingItem::class => TruckingItemPolicy::class,
        User::class => UserPolicy::class,
        Variant::class => VariantPolicy::class,
        Warehouse::class => WarehousePolicy::class,
        Waybill::class => WaybillPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Passport::routes();

        Gate::before(function ($user, $ability) {
            if ($user->hasRole('Super Admin')) {
                return $user->hasRole('Super Admin') ? true : null;
            }
        });
    }
}
