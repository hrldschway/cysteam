<?php

namespace App\Http\Livewire\Collection;

use App\Enums\CollectionPaymentStatus;
use App\Models\CancelTransaction;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CollectionTransactions extends Component
{
    use CustomWithPagination;

    protected $pageName = 'collectionTransactionPage';
    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'dueDateFilter' => ['except' => ''],
        'selectedPaymentStatus' => ['except' => ''],
        'receiptNo' => ['except' => ''],
        'startingDate' => ['except' => null],
        'endingDate' => ['except' => null],
        'orderBy' => ['except' => 'due_date_at'],
        'displayFullyPaid' => ['except' => false],
    ];

    public $selectedCustomer, $selectedCustomerText;
    public $selectedSalesperson, $displayFullyPaid = false;
    public $dueDateFilter, $dueDateTypes, $orderBy = 'due_date_at';
    public $receiptNo, $startingDate, $endingDate;
    public $selectedPaymentStatus, $paymentStatuses;
    public $salesPersons;
    public $filterToggle;

    protected function getSalesPersons()
    {
        $salesPersons = Salesperson::all();
        
        return $salesPersons;
    }

    public function updatedDisplayFullyPaid($value)
    {
        $this->displayFullyPaid = $value;
    }

    protected function getCollectionTransactions()
    {
        $collectionTransactions = CollectionTransaction::query();
        if (Customer::where('id', $this->selectedCustomer)->exists()) {
            $collectionTransactions = $collectionTransactions->whereHas('collection', function ($query) {
                $query->where('customer_id', $this->selectedCustomer);
            });
        }
        if (Salesperson::where('id', $this->selectedSalesperson)->exists()) {
            $salespersonCustomerIds = DB::table('customer_salesperson')
                ->select('customer_id')
                ->where('salesperson_id', $this->selectedSalesperson)
                ->pluck('customer_id');
            $collectionTransactions = $collectionTransactions
                ->whereHas('collection', function ($query) use ($salespersonCustomerIds) {
                    $query->whereIn('customer_id', $salespersonCustomerIds);
                });
        }
        if ($this->receiptNo) {
            $collectionTransactions = $collectionTransactions->where(function ($query) {
                $query->where('si_number', 'LIKE', '%' . $this->receiptNo . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $this->receiptNo . '%')
                    ->orWhere('po_number', 'LIKE', '%' . $this->receiptNo . '%');
            });
        }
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
            $collectionTransactions = $collectionTransactions->whereDate($this->orderBy, '>=', $this->startingDate)
                ->whereDate($this->orderBy, '<=', $this->endingDate);
        }
        if ($this->displayFullyPaid) {
			$collectionTransactions->where('balance', 0)
                ->where('source_type', '!=', Payment::class)
                    ->where('source_type', '!=', CancelTransaction::class);
		} else {
			$collectionTransactions->where('balance', '>', 0);
		}
        return $collectionTransactions->orderBy($this->orderBy)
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
