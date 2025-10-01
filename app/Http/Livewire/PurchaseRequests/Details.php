<?php

namespace App\Http\Livewire\PurchaseRequests;

use App\Enums\ChartOfAccountModule;
use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseRequestState;
use App\Models\ChartOfAccount;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\Supplier;
use App\Traits\DiscountTrait;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert, DiscountTrait, PayableTransactionTrait;

    public $purchaseRequest;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'approve'
        ];
    }

    public function mount($purchaseRequestId)
    {
        $this->purchaseRequest = PurchaseRequest::with([
            'purchaseRequestItems',
            'purchaseRequestItems.sizes',
            'purchaseRequestItems.item',
            'purchaseRequestItems.item.brand',
            'purchaseRequestItems.supplier',
            'supplier',
            'purchasePlannings'
        ])->find($purchaseRequestId);
    }

    public function review()
    {
        $this->purchaseRequest->state = PurchaseRequestState::getValue('REVIEW');
        $this->purchaseRequest->save();
    }

    public function approve()
    {
        try {
            DB::beginTransaction();
                $prefix = (companyDetails('abbreviation') ? companyDetails('abbreviation') : 'CYSTM');

                $purchaseRequest = $this->purchaseRequest;
                $purchaseRequest->state = PurchaseRequestState::getValue('APPROVED');

                $purchaseRequest->save();

                $itemsBySupplier = $purchaseRequest->purchaseRequestItems->groupBy('supplier_id');

                foreach ($itemsBySupplier as $itemBySupplier) {
                    $chartOfAccount = ChartOfAccount ::where('module', ChartOfAccountModule::PURCHASE_ORDER)->first();

                    $purchaseOrder = new PurchaseOrder($purchaseRequest->toArray());

                    $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

                    $purchaseOrder->supplier_id = $itemBySupplier->first()->supplier_id;

                    $purchaseOrder->purchase_request_id = $purchaseRequest->id;

                    $purchaseOrder->purchase_order_no = $prefix . '-' . str_pad($purchaseRequest->id, 6, '0', STR_PAD_LEFT);

                    $supplier = Supplier::find($itemBySupplier->first()->supplier_id);

                    $purchaseOrder->terms = $supplier->terms;

                    $purchaseOrder->due_date_at = $this->getSupplierDueDate($supplier);

                    if ($chartOfAccount) {
                        $purchaseOrder->chart_of_account_id = $chartOfAccount->id;
                    }

                    $purchaseOrder->save();

                    foreach ($itemBySupplier as $purchaseRequestItem) {

                        $purchaseOrderItem = new PurchaseOrderItem($purchaseRequestItem->toArray());

                        $purchaseOrderItem->original_quantity = $purchaseRequestItem->quantity;

                        $purchaseOrderItem->selling_price = $purchaseRequestItem->item->price_with_tax;

                        $purchaseOrderItem->state = PurchaseOrderItemState::getValue('IN_PROGRESS');

                        $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;

                        // Ensure we use the correct supplier item for this purchase order's supplier
                        $correctSupplierItem = \App\Models\SupplierItem::where('supplier_id', $purchaseOrder->supplier_id)
                            ->where('item_id', $purchaseRequestItem->item_id)
                            ->first();
                        
                        if ($correctSupplierItem) {
                            $purchaseOrderItem->supplier_item_id = $correctSupplierItem->id;
                        }

                        $purchaseOrderItem->save();

                        foreach ($purchaseRequestItem->sizes as $size) {
                            $purchaseOrderItem->sizes()->attach($size, ['total' => object_get($size->pivot, 'total', 1)]);
                        }
                    }

                    $purchaseOrder->purchase_order_no = $prefix . '-' . str_pad($purchaseOrder->id, 6, '0', STR_PAD_LEFT);

                    $purchaseOrder->save();

                    $this->calculatePurchaseDiscounts($purchaseOrder);

                    $this->emitTo('purchase-requests.details', 'refresh');
                    $this->emitTo('purchase-request-items.index', 'refresh');
                    $this->alert('success', '', [
                        'position' => 'center',
                        'timer' => 3000,
                        'toast' => false,
                        'text' => 'The purchase request was successfully approved.',
                    ]);
                }
            DB::commit();
        } catch(\Throwable $th) {
            DB::rollBack();
            throw($th);
        }
    }

    public function render()
    {
        return view('livewire.purchase-requests.details');
    }
}
