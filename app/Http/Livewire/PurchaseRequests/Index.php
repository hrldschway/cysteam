<?php

namespace App\Http\Livewire\PurchaseRequests;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery;

    public $selectedState = PurchaseRequestState::IN_PROGRESS;

    public $purchaseRequestStates;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function confirmDelete($purchaseRequestId)
    {
        session()->flash('status', 'Purchase request was deleted!');

        PurchaseRequest::find($purchaseRequestId)->delete();
    }

    public function confirm($purchaseRequestId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['purchaseRequestId' => $purchaseRequestId]);
    }

    public function updatedSelectedState()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->purchaseRequestStates = PurchaseRequestState::getValues();
    }

    public function render()
    {
        $purchaseRequests = PurchaseRequest::when($this->selectedState != 'All', function ($query) {
                $query->where('state', $this->selectedState);
            })->orderByDesc('created_at')->orderBy('state')->paginate();

        return view('livewire.purchase-requests.index', compact('purchaseRequests'));
    }
}
