<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Models\BorrowerApplication;
use App\Traits\CustomWithPagination;
use Illuminate\Http\Request;
use Livewire\Component;

class LoanReleases extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1]
    ];

    public $startDateRange;
    public $endDateRange;

    public function mount(Request $request)
    {
        $this->startDateRange = $request->start;
        $this->endDateRange = $request->end;
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function fetchData()
    {
        $loanReleases = BorrowerApplication::whereNotNull('released_date')->whereBetween('released_date', [$this->startDateRange, $this->endDateRange]);

        if (checkIfValidDate($this->startDateRange) && checkIfValidDate($this->endDateRange)) {
            $loanReleases->whereBetween('released_date', [$this->startDateRange, $this->endDateRange]);
        }

        $results = $loanReleases->orderBy('released_date')->paginate();

        return $results;
    }

    public function render()
    {
        $loanReleases = $this->fetchData();
        
        return view('livewire.lending-dashboard.loan-releases', compact('loanReleases'));
    }
}
