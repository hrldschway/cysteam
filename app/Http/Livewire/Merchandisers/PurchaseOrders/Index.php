<?php

namespace App\Http\Livewire\Merchandisers\PurchaseOrders;

use App\Models\Merchandiser;
use App\Models\MerchandiserPurchaseOrder;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $merchandiser;

    public function mount($merchandiserId)
    {
        $this->merchandiser = Merchandiser::find($merchandiserId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteMerchandiserPurchaseOrder'
        ];
    }

    public function delete(MerchandiserPurchaseOrder $merchandiserPurchaseOrder)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Merchandiser Purchase Order',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMerchandiserPurchaseOrder',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['merchandiserPurchaseOrder' => $merchandiserPurchaseOrder->id]
        ]);
    }

    public function deleteMerchandiserPurchaseOrder($data)
    {
        if ($merchandiserPurchaseOrder = MerchandiserPurchaseOrder::find(Arr::get($data, 'data.merchandiserPurchaseOrder'))) {
            $merchandiserPurchaseOrder->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The merchandiser purchase order has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $merchandiserPurchaseOrders = $this->merchandiser->merchandiserPurchaseOrders()
            ->searchMerchandiserPurchaseOrders($this->search)
                ->orderByDesc('id')->paginate();

        return view('livewire.merchandisers.purchase-orders.index', 
            compact('merchandiserPurchaseOrders'));
    }
}
