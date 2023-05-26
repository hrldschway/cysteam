<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\CollectionTransaction;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class LoanCollectionDetails extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedFilter' => ['except' => 'All'],
        'selectedPaymentType' => ['except' => 'All'],
        'page' => ['except' => 1]
    ];

    public $selectedFilter = 'All';

    public $selectedPaymentType = 'All';

    public $search;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function mount(Request $request)
    {
        $this->selectedFilter = $request->selectedFilter;
    }

    public function filteredPayments()
    {
        $collectionTransactions = CollectionTransaction::
		when($this->search, function ($query) {
			$query->whereHas('collection', function ($query) {
				$query->whereHas('customer', function ($query) {
					$query->searchCustomers($this->search);
				});
			});
		})->when($this->selectedPaymentType != 'All', function ($query) {
            $query->where('payment_type', $this->selectedPaymentType);
        })->when($this->selectedFilter == 'All', function ($query) {
            $query->where('payment_type', '!=', null);
        })->when($this->selectedFilter == 'principal', function ($query) {
            $query->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL);
        })->when($this->selectedFilter == 'interest', function ($query) {
            $query->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST);
        })->when($this->selectedFilter == 'vat', function ($query) {
            $query->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT);
        })->when($this->selectedFilter == 'penalty', function ($query) {
            $query->where('payment_type', PaymentAmountType::PENALTY);
        })->whereHas('loan');

        return $collectionTransactions;
    }

    public function render(Request $request)
    {
        $filter = $request->filter;

        $paymentTypes = PaymentType::getValues();
        $collectionTransactions = $this->filteredPayments()->filterByDate($filter)->orderByDesc('created_at')->paginate();

        return view('livewire.lending-dashboard.loan-collection-details', compact('collectionTransactions', 'paymentTypes'));
    }
}
