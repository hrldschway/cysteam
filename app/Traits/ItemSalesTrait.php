<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Models\ReceiptItem;
use App\Models\Salesperson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ItemSalesTrait
{
    public function popularAndUnpopularItems(Request $request, $salespersonId = null, $supplierId = 'All')
    {
        $query = ReceiptItem::select('receipt_items.item_id', 'items.name', DB::raw('SUM(receipt_items.size_quantity * receipt_items.quantity) as quantity'))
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
            ->groupBy('receipt_items.item_id', 'items.name');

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
    public function getItemPlacement($startDateRange, $endDateRange, $salespersonId = 'All', $itemName, $perPage = null)
    {
        $query = DB::table('items')
            ->select('items.id', 'items.name')
            ->selectRaw('COALESCE(COUNT(carts.id), 0) AS total_customers_placement')
            ->join('cart_items', function ($join) use ($startDateRange, $endDateRange) {
                $join->on('items.id', '=', 'cart_items.item_id')
                    ->when($startDateRange && $endDateRange, function ($query) use ($startDateRange, $endDateRange) {
                        $query->whereBetween(DB::raw('DATE(cart_items.receipt_date)'), [$startDateRange, $endDateRange]);
                    });
            })
            ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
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
            ->when($itemName, function ($query) use ($itemName) {
                $query->where('items.name', 'LIKE', '%' . $itemName . '%');
            })
            ->groupBy(
                'items.id',
                'items.name'
            )
            ->orderByDesc('total_customers_placement');

        if (intval($perPage)) {
            return $query->paginate($perPage);
        }
        return $query->get();
    }

    public function getCustomersByItemIdAndDate($itemId, $startDateRange, $endDateRange, $salespersonId = null, $search = null, $perPage = null)
    {
        $query = DB::table('cart_items')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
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
            $query->orWhere('customers.name', 'like', '%' . $search . '%')
			->orWhere('customers.contact_number', 'like', '%' . $search . '%')
			->orWhere('municipalities.name', 'like', '%' . $search . '%')
			->orWhere('barangays.name', 'like', '%' . $search . '%');
        }

        if ($salespersonId) {
            $query->where('carts.salesperson_id', $salespersonId);
        }

        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }
}
