<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Http\Requests\ReceiptEntryInventoryRequest;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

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

    public function receiptEntryInventory(ReceiptEntryInventoryRequest $request)
    {
        $receiptEntryInventory = new ReceiptEntryInventory($request->validated());
        $receiptEntryInventory->purchase_date = Carbon::parse($request->purchase_date)->format('Y-m-d');
        
        if ($receiptEntryInventory->lot_number) {
            $receiptEntryInventory->lot_expiration_date = Carbon::parse($request->lot_expiration_date)->format('Y-m-d');
        } else {
            $receiptEntryInventory->lot_expiration_date = null;
        }

        $purchaseOrderItem = PurchaseOrderItem::find($request->purchase_order_item_id);
        
        Validator::make($request->all(), [
            'quantity' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . abs($purchaseOrderItem->receiptEntry->received_quantity - $purchaseOrderItem->receiptEntryInventories->sum('quantity'))]
        ])->validate();

        $receiptEntryInventory->user()->associate($request->user())->save();

        return redirect()->route('receiptEntries.inventory', $purchaseOrderItem->receiptEntry->id)->withStatus('Receipt entry is ready to be saved to inventory');
    }

    public function receiptEntryInventoryStore(ReceiptEntry $receiptEntry)
    {
        // dd($receiptEntry->receiptEntryInventories);
        foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
            dump($receiptEntryInventory->getOriginal());
        }
        dd('aaa');
    }
}
