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
                $purchaseOrderItem->receiptEntry->total_cost = ($purchaseOrderItem->receiptEntry->received_quantity * $purchaseOrderItem->receiptEntry->cost_per_unit);
                $purchaseOrderItem->receiptEntry->save();
            } else {
                $receiptEntry = new ReceiptEntry();
                $receiptEntry->item_id = $purchaseOrderItem->item->id;
                $receiptEntry->purchase_order_item_id = $purchaseOrderItem->id;
                $receiptEntry->received_quantity = 0;
                $receiptEntry->balance = ($purchaseOrderItem->original_quantity - $receiptEntry->received_quantity);
                $receiptEntry->cost_per_unit = $purchaseOrderItem->discounted_price;
                $receiptEntry->total_cost = ($receiptEntry->cost_per_unit * $receiptEntry->received_quantity);
                $receiptEntry->save();

                foreach ($purchaseOrderItem->sizes as $size) {
                    $receiptEntry->sizes()->attach($size, ['total' => 0]);
                }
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

        $this->generateHistory($receiptEntryInventory);

        return redirect()->route('receiptEntries.inventory', $purchaseOrderItem->receiptEntry->id)->withStatus('Receipt entry is ready to be saved to inventory');
    }

    public function receiptEntryInventoryStore(ReceiptEntry $receiptEntry)
    {
        foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
            $inventory = new Inventory($receiptEntryInventory->getOriginal());
            $inventory->purchase_price = $receiptEntry->cost_per_unit;
            $inventory->save();

            if ($receiptEntryInventory->lot_number && $receiptEntryInventory->lot_expiration_date) {
                $lot = new Lot();
                $lot->lot_number = $receiptEntryInventory->lot_number;
                $lot->expiration_date = $receiptEntryInventory->lot_expiration_date;
                $lot->save();
                
                $lot->inventories()->attach($inventory);
            }

            $this->generateHistory($inventory);
        }

        if ($receiptEntry->received_quantity == $receiptEntry->receiptEntryInventories->sum('quantity')) {
						// quantity with more than 0 is allowed to store in general inventory
            $this->generateGeneralInventory($receiptEntry, GeneralInventoryType::getValue('DEBIT'), $receiptEntry->received_quantity);

            $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
            $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
            $purchaseOrderItem->save();

						return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
            ->withStatus('Receipt entry was saved to inventory!');
        }

        // warning message na walang na pasok
    }

		public function completeReceiptEntry()
		{
			// Check lahat ng item ng PO kung completed na then we can mark PO as Completed
			
			// $purchaseOrder = $receiptEntry->purchaseOrderItem->purchaseOrder;
            
			// $withGeneralInventoryCount = $purchaseOrder->purchaseOrderItems()
			// 		->whereHas('receiptEntry', function ($query) {
			// 				$query->whereHas('generalInventory');
			// 		})->count();

			// $purchaseOrderItemsCount = $purchaseOrder->purchaseOrderItems->count();

			// if (($purchaseOrderItemsCount - $withGeneralInventoryCount) === 0) {
			// 		$purchaseOrder->state = PurchaseOrderState::COMPLETED;
			// 		$purchaseOrder->save();

			// 		$this->createPayableTransaction($purchaseOrder, $purchaseOrder->supplier->payable->id, $purchaseOrder->total_amount, 'add', $purchaseOrder->due_date_at);
			// }
		}
}
