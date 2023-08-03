<?php

namespace App\Http\Livewire\Merchandisers\PurchaseOrders\PurchaseOrderItems;

use App\Models\Item;
use App\Models\MerchandiserPurchaseOrder;
use App\Models\MerchandiserPurchaseOrderItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $merchandiserPurchaseOrder;
    public $merchandiserPurchaseOrderItem;

    public function rules()
    {
        return [
            'merchandiserPurchaseOrderItem.merchandiser_customer_item_id' => ['bail', 'required', 'exists:merchandiser_customer_items,id'],
            'merchandiserPurchaseOrderItem.suggested_quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'merchandiserPurchaseOrderItem.approved_quantity' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    public function mount($merchandiserPurchaseOrderId, $merchandiserPurchaseOrderItemId = null)
    {
        $this->merchandiserPurchaseOrder = MerchandiserPurchaseOrder::find($merchandiserPurchaseOrderId);
        $this->merchandiserPurchaseOrderItem = MerchandiserPurchaseOrderItem::findOrNew($merchandiserPurchaseOrderItemId);
        $this->merchandiserPurchaseOrderItem->suggested_quantity = 0;
        $this->merchandiserPurchaseOrderItem->approved_quantity = 0;
    }

    public function updatedMerchandiserPurchaseOrderItemMerchandiserCustomerItemId($value)
    {
        $item = Item::find($value);
        $this->merchandiserPurchaseOrderItem->merchandiser_customer_item_id = $item->merchandiserCustomerItem->id;
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->merchandiserPurchaseOrderItem->id ?
        'The merchandiser purchase order item was successfully updated.' :
        'The merchandiser purchase order item was successfully created.';

        $this->merchandiserPurchaseOrderItem->merchandiser_purchase_order_id = $this->merchandiserPurchaseOrder->id;
        $this->merchandiserPurchaseOrderItem->merchandiser_customer_item_id = $this->merchandiserPurchaseOrderItem->merchandiser_customer_item_id;
        $this->merchandiserPurchaseOrderItem->suggested_quantity = $this->merchandiserPurchaseOrderItem->suggested_quantity;
        $this->merchandiserPurchaseOrderItem->approved_quantity = $this->merchandiserPurchaseOrderItem->approved_quantity;
        $this->merchandiserPurchaseOrderItem->save();

        $this->closeModal();
        $this->emitTo('merchandisers.purchase-orders.purchase-order-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.purchase-orders.purchase-order-items.form');
    }
}
