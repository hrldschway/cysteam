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

    public function inventory(ReceiptEntry $receiptEntry)
    {
        $item = $receiptEntry->item;

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        $receiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
                ->where('purchase_price', '!=', 0)->latest()->paginate(4, ['*'], 'receipt_entry_inventory_page');
        
        $freeReceiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
                ->where('purchase_price', 0)->latest()->paginate(4, ['*'], 'free_receipt_entry_inventory_page');

        return view('receipt_entry.inventory', compact('item', 'warehouses', 'receiptEntry', 'receiptEntryInventories', 'freeReceiptEntryInventories'));
    }

    public function receiptEntryInventory(ReceiptEntryInventoryRequest $request)
    {
        // dd($request->all());

        $purchaseOrderItem = PurchaseOrderItem::find($request->purchase_order_item_id);

        Validator::make($request->all(), [
            'quantity' => ['bail', 'nullable', 'numeric', 'min:0.1', 'lte:' . abs($purchaseOrderItem->receiptEntry->received_quantity - $purchaseOrderItem->receiptEntryInventories->sum('quantity'))],
            'free_quantity' => ['bail', 'nullable', 'numeric', 'min:0.1', 'lte:' . abs($purchaseOrderItem->receiptEntry->received_quantity - ($purchaseOrderItem->receiptEntryInventories->sum('quantity') + $request->quantity))]
        ])->validate();
        
        if ($request->quantity == 0 && $request->free_quantity == 0) {
            return redirect()->route('receiptEntries.inventory', $purchaseOrderItem->receiptEntry->id)->withError('Unable to create inventory!');
        }

        DB::transaction(function () use ($request) {
            if (!is_null($request->quantity)) {
                $receiptEntryInventory = new ReceiptEntryInventory($request->validated());
                $receiptEntryInventory->purchase_date = Carbon::parse($request->purchase_date)->format('Y-m-d');
                $receiptEntryInventory->quantity = $request->quantity ?? 0;
    
                if ($receiptEntryInventory->lot_number) {
                    $receiptEntryInventory->lot_expiration_date = Carbon::parse($request->lot_expiration_date)->format('Y-m-d');
                } else {
                    $receiptEntryInventory->lot_expiration_date = null;
                }
                
                $receiptEntryInventory->user()->associate($request->user())->save();
    
                $this->generateHistory($receiptEntryInventory);
            }
    
            if (!is_null($request->free_quantity)) {
                $receiptEntryInventory = new ReceiptEntryInventory($request->validated());
                $receiptEntryInventory->purchase_date = Carbon::parse($request->purchase_date)->format('Y-m-d');
                $receiptEntryInventory->quantity = $request->free_quantity;
                $receiptEntryInventory->purchase_price = 0;
    
                if ($receiptEntryInventory->lot_number) {
                    $receiptEntryInventory->lot_expiration_date = Carbon::parse($request->lot_expiration_date)->format('Y-m-d');
                } else {
                    $receiptEntryInventory->lot_expiration_date = null;
                }
    
                $receiptEntryInventory->user()->associate($request->user())->save();
    
                $this->generateHistory($receiptEntryInventory);
            }
        });

        return redirect()->route('receiptEntries.inventory', $purchaseOrderItem->receiptEntry->id)->withStatus('Receipt entry is ready to be saved to inventory');
    }

    public function receiptEntryInventoryStore(ReceiptEntry $receiptEntry)
    {
        // dd($receiptEntry->receiptEntryInventories);
        // foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
        //     $inventory = new Inventory($receiptEntryInventory->getOriginal());
        //     $inventory->source_type = get_class($receiptEntryInventory->purchaseOrderItem);
        //     $inventory->source_id = $receiptEntryInventory->purchaseOrderItem->id;
        //     $inventory->save();

        //     if ($receiptEntryInventory->lot_number && $receiptEntryInventory->lot_expiration_date) {
        //         $lot = new Lot();
        //         $lot->lot_number = $receiptEntryInventory->lot_number;
        //         $lot->expiration_date = $receiptEntryInventory->lot_expiration_date;
        //         $lot->save();

        //         $lot->inventories()->attach($inventory);
        //     }

        //     $this->generateHistory($inventory);
        // }

        // if ($receiptEntry->received_quantity == $receiptEntry->receiptEntryInventories->sum('quantity')) {
        //     if($receiptEntry->received_quantity > 0) {
        //         $this->generateGeneralInventory($receiptEntry, GeneralInventoryType::DEBIT, $receiptEntry->received_quantity);
        //     }

        //     $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
        //     $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
        //     $purchaseOrderItem->save();

		// 	return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
        //         ->withStatus('Receipt entry was saved to inventory!');
        // }

        // return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
        //     ->withError('No receipt entry was inserted to inventory!');

        DB::transaction(function () use ($receiptEntry) {
            foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
                $inventory = new Inventory($receiptEntryInventory->getOriginal());
                $inventory->source_type = get_class($receiptEntryInventory->purchaseOrderItem);
                $inventory->source_id = $receiptEntryInventory->purchaseOrderItem->id;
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
                if($receiptEntry->received_quantity > 0) {
                    $this->generateGeneralInventory($receiptEntry, GeneralInventoryType::DEBIT, $receiptEntry->received_quantity);
                }
    
                $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
                $purchaseOrderItem->save();
    
                // return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
                //     ->withStatus('Receipt entry was saved to inventory!');
            }
    
            // return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
            //     ->withError('No receipt entry was inserted to inventory!');
        });

        // $purchaseOrderItem = $receiptEntry->purchaseOrderItem;

        // if ($receiptEntry->received_quantity > $purchaseOrderItem->inventories->sum('quantity')) {
        //     return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
        //         ->withStatus('Receipt entry was saved to inventory!');
        // } else {
        //     return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchaseOrder->id)
        //         ->withError('No receipt entry was inserted to inventory!');
        // }
    }

	public function completePurchaseOrder(PurchaseOrder $purchaseOrder)
	{
		  $isCompleted = $purchaseOrder->purchaseOrderItems()
			    ->where('state', PurchaseOrderItemState::IN_PROGRESS)->doesntExist();

      if($isCompleted) {
          $purchaseOrder->state = PurchaseOrderState::COMPLETED;
          $purchaseOrder->save();

          if($purchaseOrder->supplier->payable && $purchaseOrder->total_amount > 0) {
            $this->createPayableTransaction($purchaseOrder, $purchaseOrder->supplier->payable->id, $purchaseOrder->total_amount, 'add', $purchaseOrder->due_date_at);
          }
          return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id)->withStatus('The purchase order was completed.');
      }
		  return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id)->withError('The purchase order was not completed.');
	}

  public function receiptEntryAddItem(PurchaseOrder $purchaseOrder)
  {
    return view('receipt_entry.add_item.create', compact('purchaseOrder'));
  }
}
