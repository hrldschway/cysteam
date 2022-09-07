<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $collectionId;

    public $selectedFilter = 'All';

    public $selectedCollectionGroup = 'All';

    public $startDateRange;

    public $endDateRange;

    public $isModal = false;

    public $collectionTransactionId;

    public $collectionGroupId;

    public $customerId;

    protected $queryString = [
        'selectedFilter' => ['except' => 'All'],
        'selectedCollectionGroup' => ['except' => 'All'],
    ];

    protected function rules()
    {
        return [
            'collectionGroupId' => ['required'],
        ];
    }

    protected function getListeners()
    {
        return [
            'updateRemarks' => '$refresh',
        ];
    }

    public function openCreateModal($collectionTransactionId)
    {
        $this->resetForm();
        $this->isModal = true;
        $this->getItems();
        $this->collectionTransactionId = $collectionTransactionId;
    }

    private function resetForm()
    {
        $this->reset([
            'collectionGroupId',
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-collection-groups');
    }

    public function store()
    {
        $validated = $this->validate();

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);

        if ($this->collectionGroupId != null) {
            $paymentCollectionTransactions = CollectionTransaction::where('source_type', 'app\Models\Payment')
                ->where('reference_id', $this->collectionTransactionId)->get();
            foreach ($paymentCollectionTransactions as $paymentCollectionTransaction) {
                $paymentCollectionTransaction->collection_group_id = $this->collectionGroupId;
                $paymentCollectionTransaction->save();
            }
            $collectionTransaction->collection_group_id = $this->collectionGroupId;
            $collectionTransaction->save();
        }

        session()->flash('message', 'Collection Group was attached.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function confirmDetach($collectionTransactionId)
    {
        $collectionTransaction = CollectionTransaction::find($collectionTransactionId);
        
        if ($collectionTransaction->collection_group_id) {
            $paymentCollectionTransactions = CollectionTransaction::where('source_type', 'app\Models\Payment')
                ->where('reference_id', $collectionTransactionId)->get();
            foreach ($paymentCollectionTransactions as $paymentCollectionTransaction) {
                $paymentCollectionTransaction->collection_group_id = null;
                $paymentCollectionTransaction->save();
            }
            $collectionTransaction->collection_group_id = null;
            $collectionTransaction->save();
        }

        session()->flash('message', 'Collection Group was detached.');

        $this->resetForm();
        
        $this->closeCreateModal();
    }

    public function detach($collectionTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirmDetach', ['collectionTransactionId' => $collectionTransactionId]);
    }

    public function closeCreateModal()
    {
        $this->dispatchBrowserEvent('reset-collection-group-select');
        $this->resetForm();
        $this->isModal = false;    
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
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
        $this->collectionId = $collectionId;

        $collection = Collection::find($this->collectionId);
        $this->customerId = $collection->customer_id;
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);

        $customer = Customer::find($this->customerId);

        $collectionGroups = $customer->collectionGroups()->get();

        $collectionTransactions = CollectionTransaction::where('collection_id', $collection->id)
                                    ->when($this->startDateRange && $this->endDateRange, function($query) {
                                        $query->whereDate('created_at', '>=', $this->startDateRange)
                                            ->whereDate('created_at', '<=', $this->endDateRange);
                                    })->when($this->selectedFilter == 'payment', function ($query) {
                                        $query->where('source_type', '=', 'App\Models\Payment');
                                    })
                                    ->when($this->selectedCollectionGroup != 'All', function ($query) {
                                        $query->where('collection_group_id', $this->selectedCollectionGroup);
                                    })
                                    ->when($this->selectedFilter == 'unpaid', function ($query) {
                                        $query->where('balance', '!=', 0)->where('source_type', '!=', 'App\Models\Payment');
                                    })->orderByDesc('id')->get();

        return view('livewire.collection.transaction', compact('collection', 'collectionTransactions', 'collectionGroups'));
    }
}
