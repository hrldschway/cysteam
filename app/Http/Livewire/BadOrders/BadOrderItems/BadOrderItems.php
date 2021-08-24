<?php

namespace App\Http\Livewire\BadOrders\BadOrderItems;

use App\Models\BadOrder;
use Livewire\Component;
use Livewire\WithPagination;

class BadOrderItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $badOrderId;

    public function mount($badOrderId)
    {
        $this->badOrderId = $badOrderId;
    }

    public function render()
    {
        $badOrder = BadOrder::find($this->badOrderId);

        $badOrderItems = $badOrder->badOrderItems()->paginate();

        return view('livewire.bad-orders.bad-order-items.bad-order-items', compact('badOrder', 'badOrderItems'));
    }
}
