<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\LoanState;
use App\Models\Loan;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class LoanStatus extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1]
    ];

    public $selectedFilter = 'All';

    public $search;

    public $loanState;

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

    public function render(Request $request)
    {
        $filter = $request->filter;

        $loans = Loan::when($this->selectedFilter == 'open', function ($query) {
            $query->where('state', LoanState::OPEN);
        })->when($this->selectedFilter == 'fullyPaid', function ($query) {
            $query->where('state', LoanState::FULLY_PAID);
        })->when($this->selectedFilter == 'default', function ($query) {
            $query->where('state', LoanState::DEFAULT);
        })->when($this->selectedFilter == 'notTaken', function ($query) {
            $query->where('state', LoanState::NOT_TAKEN_UP);
        })->when($this->selectedFilter == 'rejected', function ($query) {
            $query->where('state', LoanState::REJECTED);
        })->when($this->selectedFilter == 'processing', function ($query) {
            $query->where('state', LoanState::PROCESSING);
        })->filterByDate($filter)->orderBy('created_at')
        ->paginate();
        return view('livewire.lending-dashboard.loan-status', compact('loans'));
    }
}
