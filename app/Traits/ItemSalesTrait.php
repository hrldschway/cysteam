<?php

namespace App\Traits;

use App\Models\ReceiptItem;
use App\Models\Salesperson;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ItemSalesTrait
{
    public function popularAndUnpopularItems(Request $request, $salespersonId = null, $supplierId = 'All')
    {
        $query = ReceiptItem::select('receipt_items.item_id', 'items.name', DB::raw('SUM(receipt_items.size_quantity * receipt_items.quantity) as quantity'), 'items.price')
            ->join('cart_items', 'cart_items.booking_item_id', '=', 'receipt_items.booking_item_id')
            ->join('items', 'items.id', 'receipt_items.item_id')
            ->join('carts', 'carts.id', 'cart_items.cart_id')
            ->when($salespersonId, function ($query) use ($salespersonId) {
                $query->where('carts.salesperson_id', $salespersonId);
            })
            ->where('receipt_items.state', 'Completed')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('items')
                    ->whereRaw('receipt_items.item_id = items.id')
                    ->where('items.name', 'like', '%')
                    ->whereNull('items.deleted_at');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('receipts')
                    ->whereRaw('receipt_items.receipt_id = receipts.id')
                    ->where('is_first_receipt', 1);
            })
            ->whereBetween('receipt_items.receipt_date', [$request->start, $request->end])
            ->groupBy('receipt_items.item_id', 'items.name', 'items.price');

        return $query;
    }

    /**
     * Get the placement of items based on total customers who bought them.
     *
     * @param  string|null  $startDateRange
     * @param  string|null  $endDateRange
     * @param  int|null  $salespersonId
     * @param  string|null  $itemName
     * @param  int|null  $perPage
     * @return Illuminate\Support\Collection
     */
    public function getItemPlacement($startDateRange, $endDateRange, $salespersonId = 'All', $supplierId = null, $itemName, $perPage = null, $customerCategory = 'All')
    {
        $query = DB::table('items')
            ->select('items.id', 'items.name')
            ->selectRaw('COALESCE(COUNT(DISTINCT carts.customer_id), 0) AS total_customers_placement')
            ->join('cart_items', function ($join) use ($startDateRange, $endDateRange) {
                $join->on('items.id', '=', 'cart_items.item_id')
                    ->when($startDateRange && $endDateRange, function ($query) use ($startDateRange, $endDateRange) {
                        $query->whereBetween(DB::raw('DATE(cart_items.receipt_date)'), [$startDateRange, $endDateRange]);
                    });
            })
            ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
            ->where('carts.state', '=', 'Completed')
            ->when(
                checkIfValidDate($startDateRange) && checkIfValidDate($endDateRange),
                function ($query) use ($startDateRange, $endDateRange) {
                    $query->whereBetween(
                        'cart_items.receipt_date',
                        [$startDateRange, $endDateRange]
                    );
                }
            )
            ->when(
                Salesperson::where('id', $salespersonId)->exists(),
                function ($query) use ($salespersonId) {
                    $query->where('carts.salesperson_id', $salespersonId);
                }
            )
            ->when(
                Supplier::where('id', $supplierId)->exists(),
                function ($query) use ($supplierId) {
                    $query->where('supplier_items.supplier_id', $supplierId);
                }
            )
            ->when($itemName, function ($query) use ($itemName) {
                $query->where('items.name', 'LIKE', '%' . $itemName . '%');
            })
            ->when($customerCategory != 'All', function ($query) use ($customerCategory) {
                $query->where('customers.customer_category_id', $customerCategory);
            })
            ->groupBy(
                'items.id',
                'items.name'
            )
            ->orderBy('total_customers_placement', 'desc')
            ->distinct('carts.customer_id');

        if (intval($perPage)) {
            return $query->paginate($perPage);
        }
        return $query->get();
    }

    public function getCustomersByItemIdAndDate($itemId, $startDateRange, $endDateRange, $salespersonId = null, $supplierId = null, $search = null, $perPage = null)
    {
        $query = DB::table('cart_items')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'cart_items.item_id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
			->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
			->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
            ->select('customers.id', 'customers.name', 'customers.contact_number', 'municipalities.name as municipality', 'barangays.name as barangay', 'items.id as item_id', 'items.name as item_name')
            ->where('carts.state', '=', 'Completed')
            ->where('cart_items.item_id', '=', $itemId)
            ->when($startDateRange && $endDateRange, function ($query) use ($startDateRange, $endDateRange) {
                $query->whereBetween('carts.receipt_date', [$startDateRange, $endDateRange]);
            });

        if ($search) {
            $query->where('customers.name', 'LIKE', '%' . $search . '%')
			->orWhere('customers.contact_number', 'LIKE', '%' . $search . '%')
			->orWhere('municipalities.name', 'LIKE', '%' . $search . '%')
			->orWhere('barangays.name', 'LIKE', '%' . $search . '%');
        }

        if ($salespersonId) {
            $query->where('carts.salesperson_id', $salespersonId);
        }

        if ($supplierId) {
            $query->where('supplier_items.supplier_id', $supplierId);
        }

        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    public function itemRankingBasedOnProfit($search = null, $salespersonId = 'All', $start = null, $end = null)
    {
        $data = DB::table('cart_items')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->select(
                'items.id',
                'items.name',
                DB::raw('SUM(cart_items.quantity) as quantity'),
                DB::raw('SUM((cart_items.quantity * cart_items.price) - (cart_items.quantity * cart_items.cost)) AS total_profit')
            )
            ->when($salespersonId != 'All', function ($query) use ($salespersonId) {
                $query->where('carts.salesperson_id', $salespersonId);
            })
            ->when($search != null, function ($query) use ($search) {
                $query->where('items.name', 'LIKE', '%' . $search . '%');
            })
            ->when($start && $end, function ($query) use ($start, $end) {
                $query->whereBetween(DB::raw('DATE(carts.receipt_date)'), [$start, $end]);
            })
            ->groupBy('items.id', 'items.name')
            ->orderBy('total_profit', 'DESC');

        return $data;
    }

    public function supplierItemSales($supplierId, $start, $end)
    {
        $startDate = $start ? Carbon::parse($start)->startOfDay()->format('Y-m-d H:i:s') : Carbon::parse(now())->startOfDay()->format('Y-m-d H:i:s');
        $endDate = $end ? Carbon::parse($end)->endOfDay()->format('Y-m-d H:i:s') : Carbon::parse(now())->endOfDay()->format('Y-m-d H:i:s');

        $result = DB::table('supplier_items')
            ->join('cart_items', 'cart_items.item_id', '=', 'supplier_items.item_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->whereBetween(DB::raw('DATE(carts.receipt_date)'), [$startDate, $endDate])
            ->where('supplier_items.supplier_id', $supplierId)
            ->groupBy('items.id', 'items.name')
            ->select(
                'items.id',
                'items.name',
                DB::raw('SUM(cart_items.quantity) as quantity'),
                DB::raw('SUM(cart_items.quantity * cart_items.cost) as total_cost'),
                DB::raw('SUM(cart_items.quantity * cart_items.price) as total_sales'),
                DB::raw('SUM((cart_items.quantity * cart_items.price) - (cart_items.quantity * cart_items.cost)) as total_profit')
            )
            ->orderBy('total_profit', 'DESC');

        return $result;
    }
}
