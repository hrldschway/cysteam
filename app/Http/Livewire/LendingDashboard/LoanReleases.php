<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\LoanState;
use App\Models\BorrowerApplication;
use App\Models\Loan;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class LoanReleases extends Component
{
    use WithPagination;

    protected $queryString = [
        'page' => ['except' => 1]
    ];

    public $loanState;

    public function updated()
    {
        $this->resetPage();
    }

    public function render(Request $request)
    {
        $filter = $request->filter;

        $loanReleases = BorrowerApplication::whereNotNull('released_date')->filterByDate($filter)->orderBy('released_date')->paginate();

        
        return view('livewire.lending-dashboard.loan-releases', compact('loanReleases'));
    }
}
