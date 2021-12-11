<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseOrderItemState;
use App\Http\Requests\ReceiptEntryInventoryRequest;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Traits\HistoryTrait;
use App\Traits\GeneralInventorable;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReceiptEntryController extends Controller
{
    use GeneralInventorable, HistoryTrait, PayableTransactionTrait;
    /**
     * Display a listing of the suppliers with purchase order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $suppliers = Supplier::whereHas('purchaseOrders', function ($query) {
            $query->where('state', PurchaseOrderState::IN_PROGRESS);
        })->searchSuppliers($request->get('searchSupplier'))->paginate(15);

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        // return view('receipt_entry.index', compact('suppliers'));

        return $suppliers->isEmpty() ? view('receipt_entry.empty') : view('receipt_entry.index', compact('suppliers'));
    }

    public function supplierPurchaseOrder(Request $request, Supplier $supplier)
    {
        $purchaseOrders = $supplier->purchaseOrders()->where('state', PurchaseOrderState::IN_PROGRESS)
            ->searchPurchaseOrders($request->get('searchPurchaseOrder'))->orderByDesc('id')->paginate();

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('receipt_entry.supplier_purchase_order', compact('purchaseOrders'));
    }

    public function receiptEntry(PurchaseOrder $purchaseOrder)
    {
        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            if ($purchaseOrderItem->receiptEntry) {
                $purchaseOrderItem->receiptEntry->balance = ($purchaseOrderItem->original_quantity - $purchaseOrderItem->receiptEntry->received_quantity);
                $purchaseOrderItem->receiptEntry->cost_per_unit = $purchaseOrderItem->discounted_price;
                $purchaseOrderItem->receiptEntry->total_cost = ($purchaseOrderItem->receiptEntry->received_quantity * $purchaseOrderItem->discounted_unit_price);
                $purchaseOrderItem->receiptEntry->save();
            } else {
                $receiptEntry = new ReceiptEntry();
                $receiptEntry->item_id = $purchaseOrderItem->item->id;
                $receiptEntry->purchase_order_item_id = $purchaseOrderItem->id;
                $receiptEntry->received_quantity = 0;
                $receiptEntry->balance = ($purchaseOrderItem->original_quantity - $receiptEntry->received_quantity);
                $receiptEntry->cost_per_unit = $purchaseOrderItem->discounted_price;
                $receiptEntry->total_cost = ($purchaseOrderItem->discounted_unit_price * $receiptEntry->received_quantity);
                $receiptEntry->save();

                foreach ($purchaseOrderItem->sizes as $size) {
                    $receiptEntry->sizes()->attach($size, ['total' => 0]);
                }
            }
        }

        return view('purchase_orders.receiptEntry', compact('purchaseOrder'));
    }
    
    public function completePurchaseOrder(PurchaseOrder $purchaseOrder)
    {
        $isCompleted = $purchaseOrder->purchaseOrderItems()
                ->where('state', PurchaseOrderItemState::IN_PROGRESS)->doesntExist();

        if ($isCompleted) {
            $purchaseOrder->state = PurchaseOrderState::COMPLETED;
            $purchaseOrder->save();

            if ($purchaseOrder->supplier->payable && $purchaseOrder->payable_amount > 0) {
                $this->createPayableTransaction($purchaseOrder, $purchaseOrder->supplier->payable->id, $purchaseOrder->payable_amount, 'add', $purchaseOrder->due_date_at);
            }
            return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id)->withStatus('The purchase order was completed.');
        }
        return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id)->withError('The purchase order was not completed.');
    }

    public function receiptEntryAddItem(PurchaseOrder $purchaseOrder)
    {
        return view('receipt_entry.add_item.create', compact('purchaseOrder'));
    }

    public function warehouses(Request $request)
    {
        $warehouses = Warehouse::query();
        $warehouses->select('id', 'name as text');

        if($request->search) {
            $warehouses->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $warehouses->orderBy('name');
        $warehouses = $warehouses->simplePaginate(5);

        return response()->json([
            'results' => $warehouses->items(),
            'hasMorePages' => $warehouses->hasMorePages()
        ]);
    }
}
