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

    public $selectedState;

    public $purchaseRequestStates;

    public $startDate, $endDate;

    protected function getPurchaseRequestQuery()
    {
        $purchaseRequestQuery = PurchaseRequest::query();
        if (in_array($this->selectedState, PurchaseRequestState::getValues())) {
            $purchaseRequestQuery = $purchaseRequestQuery->where('state', $this->selectedState);
        }
        if ($this->startDate && $this->endDate) {
            $purchaseRequestQuery = $purchaseRequestQuery->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }
        return $purchaseRequestQuery;
    }

    protected function getPaginatedPurchaseRequests()
    {
        return $this->getPurchaseRequestQuery()
            ->orderByDesc('created_at')->orderBy('state')->paginate();
    }

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function generatePurchaseRequestSummary()
    {
        dump('generating purchase request summary');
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
        $this->selectedState = PurchaseRequestState::IN_PROGRESS;
    }

    public function render()
    {
        $purchaseRequests = $this->getPaginatedPurchaseRequests();
        return view('livewire.purchase-requests.index', compact('purchaseRequests'));
    }
}
