<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\ReceiptItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait SupplierReportTrait
{
    public function totalCartItems(Request $request, $supplierId)
    {
        $totalCartItems = ReceiptItem::selectRaw(
            "sum(total_amount) as total_amount, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(discount) as item_discount,
                sum(gross_profit) as gross_profit"
            )->whereHas('item', function ($query) use ($request, $supplierId) {
                $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%')
                    ->whereHas('supplierItems', function ($query) use ($supplierId) {
                        $query->whereHas('supplier', function ($query) use ($supplierId) {
                            $query->whereHas('users', function ($query) use ($supplierId) {
                                $query->where('id', $supplierId);
                            });
                        });
                    });
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            })->where('state', CartItemState::COMPLETED);

        return filterByDate($totalCartItems)->first();
    }

    public function cartItems(Request $request, $supplierId)
    {
        $cartItems = ReceiptItem::with('item')
            ->select('item_id')
            ->selectRaw("sum(size_quantity * quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                sum(discount) as item_discount,
                sum(total_amount) as total_amount,
                avg(price) as price")
            ->whereHas('item', function ($query) use ($request, $supplierId) {
                $query->where('items.name', 'LIKE', '%' . $request->searchItem . '%')
                    ->whereHas('supplierItems', function ($query) use ($supplierId) {
                        $query->whereHas('supplier', function ($query) use ($supplierId) {
                            $query->whereHas('users', function ($query) use ($supplierId) {
                                $query->where('id', $supplierId);
                            });
                        });
                    });
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            })->where('state', CartItemState::COMPLETED);

        return filterByDate($cartItems, 'created_at')
            ->groupBy('item_id')->orderByDesc('quantity')->paginate();
    }

    public function popularItems(Request $request, $supplierId)
    {
        $cartItems = ReceiptItem::with('item')
            ->select('item_id')
            ->selectRaw("sum(size_quantity * quantity) as quantity")
            ->whereHas('item', function ($query) use ($request, $supplierId) {
                $query->where('items.name', 'LIKE', '%' . $request->searchItem . '%')
                    ->whereHas('supplierItems', function ($query) use ($supplierId) {
                        $query->whereHas('supplier', function ($query) use ($supplierId) {
                            $query->whereHas('users', function ($query) use ($supplierId) {
                                $query->where('id', $supplierId);
                            });
                        });
                    });
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            })->where('state', CartItemState::COMPLETED);

        return filterByDate($cartItems, 'created_at')
            ->groupBy('item_id');
    }

    public function topCustomers(Request $request, $supplierId)
    {
        $start = now();
        $end = now();

        if (!$request->start && !$request->end) {
            $startDate = Carbon::parse($start)->format('Y-m-d');
            $endDate = Carbon::parse($end)->format('Y-m-d');
        }

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $customers = Customer::selectRaw('customers.id, customers.name, 
                customers.contact_number, municipalities.name as municipality, 
                sum(receipt_items.total_amount) as total_sales')
            ->join('receipts', function ($query) {
                $query->on('receipts.customer_id', '=', 'customers.id')
                    ->where('is_first_receipt', true);
            })->join('receipt_items', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'receipt_items.item_id')
            ->join('suppliers', 'suppliers.id' , '=', 'supplier_items.supplier_id')
            ->join('users', 'users.id', '=', 'suppliers.user_id')
            ->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
            ->where('users.id', $supplierId)
            ->whereDate('receipts.receipt_date', '>=', $startDate)
            ->whereDate('receipts.receipt_date', '<=', $endDate)
            ->where('receipt_items.state', CartItemState::COMPLETED)
            ->where(function ($query) use ($request) {
                $query->where('personnel_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('company', 'LIKE', '%' . $request->search . '%')
                ->orWhere('extension_name', 'LIKE', '%' . $request->search . '%');
            })->groupBy('customers.id', 'customers.name', 'customers.contact_number', 'municipality');
            
        return $customers;
    }

    public function inventory(Request $request, $supplierId)
    {
        $inventories = Inventory::with('item')
            ->select('item_id')
            ->selectRaw("sum(quantity) as quantity")
            ->whereHas('item', function ($query) use ($request, $supplierId) {
                $query->where('items.name', 'LIKE', '%' . $request->searchItem . '%')
                ->whereHas('supplierItems', function ($query) use ($supplierId) {
                    $query->whereHas('supplier', function ($query) use ($supplierId) {
                        $query->whereHas('users', function ($query) use ($supplierId) {
                            $query->where('id', $supplierId);
                        });
                    });
                });
            });

        return $inventories->groupBy('item_id')->paginate();
    }

    public function getTopItems($supplierId = null, $startDateRange = null, $endDateRange = null, $orderBy = 'quantity', $orderByDirection = 'desc', $perPage = null)
    {
        $query = DB::table('inventory_withdrawal_items')
            ->join('inventory_withdrawals', 'inventory_withdrawals.id', '=', 'inventory_withdrawal_items.inventory_withdrawal_id')
            ->join('items', 'items.id', '=', 'inventory_withdrawal_items.item_id')
            ->select('items.id AS item_id', 'items.name', DB::raw('SUM(inventory_withdrawal_items.quantity) AS quantity'))
            ->where('inventory_withdrawals.is_submitted', '=', 1);

        if ($supplierId !== null) {
            $query->where('inventory_withdrawals.supplier_id', '=', $supplierId);
        }

        if ($startDateRange !== null && $endDateRange !== null) {
            $query->whereBetween(DB::raw('DATE(inventory_withdrawals.date)'), [$startDateRange, $endDateRange]);
        }

        $query->groupBy('items.id', 'items.name')
            ->orderBy($orderBy, $orderByDirection);

        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    public function getSalesByCategory($fromDate = null, $toDate = null, $supplierId = null, $search = '')
    {
        $fromDate = $fromDate ?: Carbon::now()->startOfMonth()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfMonth()->toDateString();

        $query = DB::table('supplier_items')
            ->select('categories.name', DB::raw('sum(total_amount) as total_sales'))
            ->join('cart_items', 'cart_items.item_id', '=', 'supplier_items.item_id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->join('categories', 'categories.id', '=', 'items.category_id')
            ->where('carts.state', '=', 'Completed')
            ->whereBetween('cart_items.receipt_date', [$fromDate, $toDate])
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sales');

        if ($supplierId) {
            $query->where('supplier_items.supplier_id', '=', $supplierId);
        }

        if ($search != '') {
            $query->where('categories.name', 'LIKE', '%' . $search . '%');
        }

        return $query;
    }

    public function getMonthlySalesByCurrentYear($supplierId = null)
    {
        $currentYear = Carbon::now()->year;

        $query = DB::table('supplier_items')
            ->select(DB::raw('MONTH(cart_items.receipt_date) as month'), DB::raw('sum(total_amount) as total_sales'))
            ->join('cart_items', 'cart_items.item_id', '=', 'supplier_items.item_id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->whereYear('cart_items.receipt_date', $currentYear)
            ->where('carts.state', '=', 'Completed')
            ->groupBy(DB::raw('MONTH(cart_items.receipt_date)'));

        if ($supplierId) {
            $query->where('supplier_items.supplier_id', '=', $supplierId);
        }

        $salesData = $query->get()->keyBy('month');

        $salesByMonth = collect(range(1, 12))->mapWithKeys(function ($month) use ($salesData) {
            return [$month => $salesData->get($month)->total_sales ?? 0];
        });

        return $salesByMonth;
    }

    public function getMonthlySalesByPreviousYear($supplierId = null)
    {
        $previousYear = Carbon::now()->subYear()->year;

        $query = DB::table('supplier_items')
            ->select(DB::raw('MONTH(cart_items.receipt_date) as month'), DB::raw('sum(total_amount) as total_sales'))
            ->join('cart_items', 'cart_items.item_id', '=', 'supplier_items.item_id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->whereYear('cart_items.receipt_date', $previousYear)
            ->where('carts.state', '=', 'Completed')
            ->groupBy(DB::raw('MONTH(cart_items.receipt_date)'));

        if ($supplierId) {
            $query->where('supplier_items.supplier_id', '=', $supplierId);
        }

        $salesData = $query->get()->keyBy('month');

        $salesByMonth = collect(range(1, 12))->mapWithKeys(function ($month) use ($salesData) {
            return [$month => $salesData->get($month)->total_sales ?? 0];
        });

        return $salesByMonth;
    }

    public function getSales($fromDate = null, $toDate = null, $supplierId = null, $limit = 15, $itemName = '', $orderBy = 'desc')
    {
        // Default to the first and last day of the current month if no dates are provided
        $fromDate = $fromDate ?: Carbon::now()->startOfMonth()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfMonth()->toDateString();

        $query = DB::table('supplier_items')
            ->select('items.name', DB::raw('sum(cart_items.total_amount) as total_sales'), 'items.unit_of_measurement', DB::raw('sum(cart_items.quantity)/items.uom_quantity as quantity'))
            ->join('items', 'items.id', '=', 'supplier_items.item_id')
            ->join('cart_items', 'cart_items.item_id', '=', 'supplier_items.item_id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->where('carts.state', '=', 'Completed')
            ->whereBetween(DB::raw('DATE(carts.receipt_date)'), [$fromDate, $toDate])
            ->groupBy('items.id', 'items.name', 'items.unit_of_measurement', 'items.uom_quantity')
            ->orderBy('total_sales', $orderBy);

        if ($supplierId) {
            $query->where('supplier_items.supplier_id', '=', $supplierId);
        }

        if ($itemName != '') {
            $query->where('items.name', 'like', '%' . $itemName . '%');
        }

        return $query->paginate($limit);
    }

    public function getItemSalesReport($fromDate = null, $toDate = null, $supplierId = null, $itemName = '', $limit = 10)
    {
        // Default to the first and last day of the current year if no dates are provided
        $fromDate = $fromDate ?: Carbon::now()->startOfYear()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfYear()->toDateString();

        $query = DB::table('cart_items')
            ->select('items.id as item_id', 'items.name', DB::raw('SUM(cart_items.total_amount) as total_sales'), 
                    DB::raw('COUNT(carts.customer_id) as total_customers'), DB::raw('COUNT(DISTINCT carts.customer_id) as total_unique_customers'), 
                    DB::raw('COUNT(carts.customer_id) - COUNT(DISTINCT carts.customer_id) as total_recurring_customers'))
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'cart_items.item_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->where('carts.state', '=', 'Completed')
            ->whereBetween('carts.receipt_date', [$fromDate, $toDate])
            ->groupBy('items.id', 'items.name')
            ->orderBy('total_sales', 'DESC');
            
        if ($supplierId) {
            $query->where('supplier_items.supplier_id', '=', $supplierId);
        }
        
        if ($itemName != '') {
            $query->where('items.name', 'like', '%' . $itemName . '%');
        }

        return $query->paginate($limit);
    }

    public function getWithdrawalItems($fromDate = null, $toDate = null, $supplierId = null, $limit = 15, $itemName = null, $sortByQuantity = 'desc')
    {
        // Default to the first and last day of the current month if no dates are provided
        $fromDate = $fromDate ?: Carbon::now()->startOfYear()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfYear()->toDateString();

        $query = DB::table('inventory_withdrawal_items')
            ->select('items.name', 'items.unit_of_measurement', DB::raw('sum(inventory_withdrawal_items.quantity)/items.uom_quantity as quantity'))
            ->join('items', 'items.id', '=', 'inventory_withdrawal_items.item_id')
            ->join('inventory_withdrawals', 'inventory_withdrawals.id', '=', 'inventory_withdrawal_items.inventory_withdrawal_id')
            ->whereNull('inventory_withdrawals.deleted_at')
            ->whereBetween(DB::raw('DATE(inventory_withdrawals.date)'), [$fromDate, $toDate])
            ->groupBy('items.id', 'items.name', 'items.unit_of_measurement', 'items.uom_quantity');

        if ($supplierId) {
            $query->where('inventory_withdrawals.supplier_id', '=', $supplierId);
        }

        if ($itemName) {
            $query->where('items.name', 'like', '%' . $itemName . '%');
        }

        // Sort by quantity
        $query->orderBy('quantity', $sortByQuantity);

        $query = $query->paginate($limit);

        $currentPage = $query->currentPage();
        $perPage = $query->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $query->map(function ($allItem, $index) use ($startingNumber) {
            $allItem->number = $startingNumber + $index;
            return $allItem;
        });

        return $query;
    }

    public function getCustomerSales($fromDate = null, $toDate = null, $supplierId = null, $limit = 15, $customerName = '', $sortByTotalAmount = 'desc')
    {
        // Default to the first and last day of the current month if no dates are provided
        $fromDate = $fromDate ?: Carbon::now()->startOfYear()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfYear()->toDateString();

        $query = DB::table('inventory_withdrawals')
            ->select('customers.name', DB::raw('sum(inventory_withdrawals.total_amount) as total_amount'))
            ->join('customers', 'customers.id', '=', 'inventory_withdrawals.customer_id')
            ->whereBetween(DB::raw('DATE(inventory_withdrawals.date)'), [$fromDate, $toDate])
            ->groupBy('customers.id', 'customers.name');

        if ($supplierId) {
            $query->where('inventory_withdrawals.supplier_id', '=', $supplierId);
        }

        if ($customerName != '') {
            $query->where('customers.name', 'like', '%' . $customerName . '%');
        }

        $query->orderBy('total_amount', $sortByTotalAmount);

        $query = $query->paginate($limit);

        $currentPage = $query->currentPage();
        $perPage = $query->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $query->map(function ($customer, $index) use ($startingNumber) {
            $customer->number = $startingNumber + $index;
            return $customer;
        });

        return $query;
    }

    public function getCategorySales($fromDate = null, $toDate = null, $supplierId = null, $limit = 15, $categoryName = '', $sortByTotalSales = 'desc')
    {
        // Default to the first and last day of the current month if no dates are provided
        $fromDate = $fromDate ?: Carbon::now()->startOfYear()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfYear()->toDateString();

        $query = DB::table('inventory_withdrawal_items')
            ->select('categories.name', DB::raw('SUM(inventory_withdrawal_items.sales) as total_sales'))
            ->join('inventory_withdrawals', 'inventory_withdrawals.id', '=', 'inventory_withdrawal_items.inventory_withdrawal_id')
            ->join('items', 'items.id', '=', 'inventory_withdrawal_items.item_id')
            ->join('categories', 'categories.id', '=', 'items.category_id')
            ->whereNull('inventory_withdrawals.deleted_at')
            ->whereBetween(DB::raw('DATE(inventory_withdrawals.date)'), [$fromDate, $toDate])
            ->groupBy('categories.id', 'categories.name');

        if ($supplierId) {
            $query->where('inventory_withdrawals.supplier_id', '=', $supplierId);
        }

        if ($categoryName != '') {
            $query->where('categories.name', 'like', '%' . $categoryName . '%');
        }
        
        $query->orderBy('total_sales', $sortByTotalSales);

        $query = $query->paginate($limit);

        $currentPage = $query->currentPage();
        $perPage = $query->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $query->map(function ($category, $index) use ($startingNumber) {
            $category->number = $startingNumber + $index;
            return $category;
        });

        return $query;
    }

    public function getTotalAmountByMunicipality($fromDate = null, $toDate = null, $supplierId = null, $limit = 15, $municipalityName = '', $sortByTotalAmount = 'desc')
    {
        // Default to the first and last day of the current month if no dates are provided
        $fromDate = $fromDate ?: Carbon::now()->startOfYear()->toDateString();
        $toDate = $toDate ?: Carbon::now()->endOfYear()->toDateString();

        $query = DB::table('inventory_withdrawals')
            ->select('municipalities.name', DB::raw('SUM(inventory_withdrawals.total_amount) as total_amount'))
            ->join('customers', 'customers.id', '=', 'inventory_withdrawals.customer_id')
            ->join('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
            ->whereBetween(DB::raw('DATE(inventory_withdrawals.date)'), [$fromDate, $toDate])
            ->groupBy('municipalities.id', 'municipalities.name');

        if ($supplierId) {
            $query->where('inventory_withdrawals.supplier_id', '=', $supplierId);
        }

        if ($municipalityName != '') {
            $query->where('municipalities.name', 'like', '%' . $municipalityName . '%');
        }

        $query->orderBy('total_amount', $sortByTotalAmount);

        $query = $query->paginate($limit);
        $currentPage = $query->currentPage();
        $perPage = $query->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $query->map(function ($municipality, $index) use ($startingNumber) {
            $municipality->number = $startingNumber + $index;
            return $municipality;
        });

        return $query;
    }
}