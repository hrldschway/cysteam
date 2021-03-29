<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ReceiptEntryController extends Controller
{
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
                        })->suppliers($request->get('searchSupplier'))->paginate(15);

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        return view('receipt_entry.index', compact('suppliers'));
    }

    public function supplierPurchaseOrder(Request $request, Supplier $supplier)
    {
        $purchaseOrders = $supplier->purchaseOrders()->where('state', PurchaseOrderState::IN_PROGRESS)
            ->searchPurchaseOrders($request->get('searchPurchaseOrder'))->paginate();

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('receipt_entry.supplier_purchase_order', compact('purchaseOrders'));
    }

    public function receiptEntry(PurchaseOrder $purchaseOrder)
    {
        foreach($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            if($purchaseOrderItem->receiptEntry) {
                $purchaseOrderItem->receiptEntry->balance = 
                    ($purchaseOrderItem->quantity - $purchaseOrderItem->receiptEntry->received_quantity);
                $purchaseOrderItem->receiptEntry->cost_per_unit = $purchaseOrderItem->discounted_price;
                $purchaseOrderItem->receiptEntry->total_cost = ($purchaseOrderItem->receiptEntry->received_quantity * $purchaseOrderItem->receiptEntry->cost_per_unit);
                $purchaseOrderItem->receiptEntry->save();
            } else {
                $receiptEntry = new ReceiptEntry();
                $receiptEntry->item_id = $purchaseOrderItem->item->id;
                $receiptEntry->purchase_order_item_id = $purchaseOrderItem->id;
                $receiptEntry->received_quantity = 0;
                $receiptEntry->balance = ($purchaseOrderItem->quantity - $receiptEntry->received_quantity);
                $receiptEntry->cost_per_unit = $purchaseOrderItem->discounted_price;
                $receiptEntry->total_cost = ($receiptEntry->cost_per_unit * $receiptEntry->received_quantity);
                $receiptEntry->save();
            }
        }

        return view('purchase_orders.receiptEntry', compact('purchaseOrder'));
    }

    public function inventory(ReceiptEntry $receiptEntry)
    {
        $item = $receiptEntry->item;

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        return view('receipt_entry.inventory', compact('item', 'warehouses', 'receiptEntry'));
    }
}
