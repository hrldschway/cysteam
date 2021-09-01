<?php

namespace App\Http\Livewire\Deliveries;

use App\Models\Delivery;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DeliveryList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'all'],
    ];

    public $search;

    public $selectedStatus;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function confirmDelete($deliveryId)
    {
        session()->flash('status', 'Delivery was deleted!');

        Delivery::find($deliveryId)->delete();
    }

    public function confirm($deliveryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['deliveryId' => $deliveryId]);
    }

    public function render()
    {
        $deliveries = Delivery::searchDeliveries($this->search)
            ->when($this->selectedStatus == 'isDelivered', function($query) {
                $query->where('is_delivered', 1);
            })->when($this->selectedStatus == 'isPending', function($query) {
                $query->where('delivered_at', '>=', Carbon::today())->where('is_delivered', 0);
            })->when($this->selectedStatus == 'isOverdue', function($query) {
                $query->where('delivered_at', '<', Carbon::today())->where('is_delivered', 0);
            })->latest()->paginate();

        return view('livewire.deliveries.delivery-list', compact('deliveries'));
    }
}
