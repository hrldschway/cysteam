<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\LoanState;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class LoanReceivableDetails extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1]
    ];

    public $filter;

    public $search;

    public $start;

    public $end;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->filter = request()->filter;
        $this->start = request()->start ? request()->start : date('Y-m-d');
        $this->end = request()->end ? request()->end : date('Y-m-d');
    }

    public function render(Request $request)
    {
        $filter = $request->filter;
        $loans = CollectionTransaction::when($this->search, function ($query) {
                $query->whereHas('borrower', function ($query) {
                    $query->whereHas('customer', function ($query) {
                        $query->searchCustomers($this->search);
                    });
                });
            })->where('source_type', AmortizationSchedule::class)->where('balance', '!=' , 0)
            ->filterByDate($filter)->orderBy('due_date_at')
            ->paginate();

        return view('livewire.lending-dashboard.loan-receivable-details', compact('loans'));
    }
}
