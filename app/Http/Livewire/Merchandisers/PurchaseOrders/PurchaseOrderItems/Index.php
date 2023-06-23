<?php

namespace App\Http\Livewire\Merchandisers\PurchaseOrders\PurchaseOrderItems;

use App\Models\MerchandiserPurchaseOrder;
use App\Models\MerchandiserPurchaseOrderItem;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $search;
    public $merchandiserPurchaseOrder;

    public function mount($merchandiserPurchaseOrderId)
    {
        $this->merchandiserPurchaseOrder = MerchandiserPurchaseOrder::find($merchandiserPurchaseOrderId);
    }
    
    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteMerchandiserPurchaseOrderItem'
        ];
    }

    public function delete(MerchandiserPurchaseOrderItem $merchandiserPurchaseOrderItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Merchandiser Purchase Order Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMerchandiserPurchaseOrderItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['merchandiserPurchaseOrderItem' => $merchandiserPurchaseOrderItem->id]
        ]);
    }

    public function deleteMerchandiserPurchaseOrderItem($data)
    {
        if ($merchandiserPurchaseOrderItem = merchandiserPurchaseOrderItem::find(Arr::get($data, 'data.merchandiserPurchaseOrderItem'))) {
            $merchandiserPurchaseOrderItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The merchandiser purchase order item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $merchandiserPurchaseOrderItems = $this->merchandiserPurchaseOrder->merchandiserPurchaseOrderItems()
            ->searchMerchandiserPurchaseOrderItems($this->search)
                ->orderByDesc('id')->paginate();

        return view('livewire.merchandisers.purchase-orders.purchase-order-items.index', 
            compact('merchandiserPurchaseOrderItems'));
    }
}
