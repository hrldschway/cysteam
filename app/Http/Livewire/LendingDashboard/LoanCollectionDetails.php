<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\PaymentAmountType;
use App\Models\Payment;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class LoanCollectionDetails extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1]
    ];

    public $selectedFilter = 'All';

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

    public function render()
    {
        $borrowers = Payment::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->when($this->selectedFilter == 'All', function ($query) {
            $query->where('payment_amount_type', '!=', null);
        })->when($this->selectedFilter == 'principal', function ($query) {
            $query->where('payment_amount_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL);
        })->when($this->selectedFilter == 'interest', function ($query) {
            $query->where('payment_amount_type', PaymentAmountType::LENDING_LOAN_INTEREST);
        })->when($this->selectedFilter == 'vat', function ($query) {
            $query->where('payment_amount_type', PaymentAmountType::LENDING_LOAN_VAT);
        })->when($this->selectedFilter == 'penalty', function ($query) {
            $query->where('payment_amount_type', PaymentAmountType::LENDING_LOAN_VAT);
        })->orderBy('created_at')
        ->paginate();

        return view('livewire.lending-dashboard.loan-collection-details', compact('borrowers'));
    }
}
