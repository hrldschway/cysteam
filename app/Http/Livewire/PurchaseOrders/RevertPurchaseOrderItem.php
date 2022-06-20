<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\PurchaseOrderItemState;
use App\Models\PurchaseOrderItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class RevertPurchaseOrderItem extends Component
{
    use LivewireAlert;

    public $purchaseOrderItemId;

    public function getListeners()
    {
        return [
            'revertPurchaseOrderItem'
        ];
    }

    protected function getPurchaseOrderItem()
    {
        return PurchaseOrderItem::find($this->purchaseOrderItemId);
    }

    protected function showErrorMessage()
    {
        return $this->alert('error', "Can't Revert Purchase Order Item", [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'The purchase order item is still in progress.',
            'showConfirmButton' => true,
            'onConfirmed' => '',
        ]);
    }

    protected function showSuccessMessage()
    {
        return $this->alert('success', "Successfully Reverted", [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'The purchase order item has been reverted.',
            'showConfirmButton' => true,
            'onConfirmed' => '',
        ]);
    }

    public function confirmRevertPurchaseOrderItem()
    {
        return $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'showConfirmButton' => true,
            'onConfirmed' => 'revertPurchaseOrderItem',
            'showDenyButton' => false,
            'onDenied' => '',
            'text' => 'Do you really want to revert this receipt entry?',
            'denyButtonText' => 'No',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'cancelButtonText' => 'No',
        ]);
    }

    public function revertPurchaseOrderItem()
    {
        $purchaseOrderItem = $this->getPurchaseOrderItem();
        try {
            if ($purchaseOrderItem->receiptEntry->is_saved) {
                $purchaseOrderItem->state = PurchaseOrderItemState::IN_PROGRESS;
                $purchaseOrderItem->save();

                $receiptEntry = $purchaseOrderItem->receiptEntry;
                $receiptEntry->received_quantity = 0;
                $receiptEntry->total_cost = 0;
                $receiptEntry->is_saved = false;
                $receiptEntry->save();

                foreach ($receiptEntry->sizes as $size) {
                    $size->pivot->total = 0;
                    $size->pivot->save();
                }

                $purchaseOrder = $purchaseOrderItem->purchaseOrder;
                $purchaseOrder->payable_amount = 0;
                $purchaseOrder->is_finalized = false;
                $purchaseOrder->save();
                $refresh;
                $this->emitUp('refreshReceiptEntry');
                $this->showSuccessMessage();
            } else {
                $this->showErrorMessage();
            }
        } catch (\Throwable $th) {
            dump($th);
        }
    }

    public function mount($purchaseOrderItemId)
    {
        $this->purchaseOrderItemId = $purchaseOrderItemId;
    }

    public function render()
    {
        return view('livewire.purchase-orders.revert-purchase-order-item');
    }
}
