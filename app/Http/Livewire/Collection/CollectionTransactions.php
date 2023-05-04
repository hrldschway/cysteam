<?php

namespace App\Http\Livewire\Collection;

use App\Enums\CollectionPaymentStatus;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CollectionTransactions extends Component
{
    use CustomWithPagination;
    use LivewireAlert;

    protected $pageName = 'collectionTransactionPage';
    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'dueDateFilter' => ['except' => ''],
        'selectedPaymentStatus' => ['except' => ''],
        'receiptNo' => ['except' => '']
    ];

    public $selectedCustomer, $selectedCustomerText;
    public $selectedSalesperson;
    public $dueDateFilter, $dueDateTypes;
    public $receiptNo, $startingDate, $endingDate;
    public $selectedPaymentStatus, $paymentStatuses;
    public $salesPersons;
    public $filterToggle;

    protected function getSalesPersons()
    {
        $salesPersons = Salesperson::all();

        return $salesPersons;
    }

    protected function getCollectionTransactions()
    {
        $collectionTransactions = CollectionTransaction::query();
        if (Customer::where('id', $this->selectedCustomer)->exists()) {
            $collectionTransactions = $collectionTransactions->whereHas('collection', function ($query) {
                $query->where('customer_id', $this->selectedCustomer);
            });
        }
        $collectionTransactions = $collectionTransactions->whereHasMorph('source', [Cart::class], function ($query) {
            if (Salesperson::where('id', $this->selectedSalesperson)->exists()) {
                $query->where('salesperson_id', $this->selectedSalesperson);
            }

            if ($this->receiptNo) {
                $query->where(function ($query) {
                    $query->where('si_number', 'LIKE', '%' . $this->receiptNo . '%')
                        ->orWhere('dr_number', 'LIKE', '%' . $this->receiptNo . '%')
                        ->orWhere('po_number', 'LIKE', '%' . $this->receiptNo . '%');
                });
            }
        });
        if ($this->dueDateTypes->has($this->dueDateFilter)) {
            $collectionTransactions = $collectionTransactions->where('balance', '>', 0);
            switch ($this->dueDateFilter) {
                case 'upcoming':
                    $collectionTransactions = $collectionTransactions->whereNotNull('due_date_at');
                    break;
                case 'no-due-date':
                    $collectionTransactions = $collectionTransactions->whereNull('due_date_at');
                    break;
            }
        }
        if (in_array($this->selectedPaymentStatus, CollectionPaymentStatus::getValues())) {
            switch ($this->selectedPaymentStatus) {
                case CollectionPaymentStatus::FULLY_PAID:
                    $collectionTransactions = $collectionTransactions->whereHas('payments')
                        ->where('balance', 0);
                    break;
                case CollectionPaymentStatus::PARTIALLY_PAID:
                    $collectionTransactions = $collectionTransactions->whereHas('payments')
                        ->where('balance', '>', 0);
                    break;
                case CollectionPaymentStatus::UNPAID:
                    $collectionTransactions = $collectionTransactions->whereDoesntHave('payments');
            }
        }
        if (checkIfValidDate($this->startingDate) && checkIfValidDate($this->endingDate)) {
            $collectionTransactions = $collectionTransactions->whereDate('due_date_at', '>=', $this->startingDate)
                ->whereDate('due_date_at', '<=', $this->endingDate);
        }
        return $collectionTransactions->orderBy('due_date_at')
            ->paginate(15, ['*'], 'collectionTransactionPage');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function toggleFilters()
    {
        $this->filterToggle = !$this->filterToggle;
        if ($this->filterToggle) {
            $this->dispatchBrowserEvent('render-filter-inputs');
        }
    }

    public function checkIfCanGenerateTransactionsToday()
    {
        $hasTransaction = (bool) CollectionTransaction::whereIn(
            'collection_transactions.source_type',
            [Cart::class]
        )
            ->whereDate(
                'collection_transactions.created_at',
                $this->date ?? Carbon::today()->format('Y-m-d')
            )->exists();

        if (!$hasTransaction) {
            $this->alert('warning', 'No Transactions', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'Create a transaction first to be able to generate a report.',
            ]);
        } else {
            return redirect()->route('collections.exportCollectionTransactionsToday');
        }
    }

    public function mount()
    {
        $this->salesPersons = $this->getSalesPersons();
        $this->dueDateTypes = collect(['all' => 'All', 'upcoming' => 'Due Date', 'no-due-date' => 'No Due Date']);
        $this->paymentStatuses = collect(CollectionPaymentStatus::getValues())->prepend('All')->all();
        $this->filterToggle = false;
        if ($selectedCustomer = Customer::where('id', $this->selectedCustomer)->first()) {
            $this->selectedCustomerText = $selectedCustomer->name;
        } else {
            $this->selectedCustomer = 'all';
            $this->selectedCustomerText = 'All';
        }
    }

    public function render()
    {
        $collectionTransactions = $this->getCollectionTransactions();
        $this->salesPersons = $this->getSalesPersons();
        return view('livewire.collection.collection-transactions', compact('collectionTransactions'));
    }
}
