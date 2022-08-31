<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\CollectionTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $collectionId;

    public $selectedFilter = 'All';

    public $startDateRange;

    public $endDateRange;

    protected $queryString = [
        'selectedFilter' => ['except' => ''],
    ];

    protected function getListeners()
    {
        return [
            'updateRemarks' => '$refresh',
        ];
    }

    public function confirmCancel($customerId, $collectionTransactionId)
    {
      return redirect()->route('collections.cancel', [$customerId, $collectionTransactionId]);
    }

    public function confirm($customerId, $collectionTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerId' => $customerId, 'collectionTransactionId' => $collectionTransactionId]);
    }

    public function mount($collectionId)
    {
        $this->startDateRange = date('Y-m-d');
        $this->endDateRange = date('Y-m-d');
        $this->collectionId = $collectionId;
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);

        $collectionTransactions = CollectionTransaction::where('collection_id', $collection->id)
                                    ->when($this->selectedFilter == 'payment', function ($query) {
                                        $query->where('source_type', '=', 'App\Models\Payment');
                                    })
                                    ->when($this->selectedFilter == 'unpaid', function ($query) {
                                        $query->where('balance', '!=', 0)->where('source_type', '!=', 'App\Models\Payment');
                                    })->whereDate('created_at', '>=' , $this->startDateRange)
                                    ->whereDate('created_at', '<=' , $this->endDateRange)
                                    ->orderByDesc('id')->get();

        return view('livewire.collection.transaction', compact('collection', 'collectionTransactions'));
    }
}
