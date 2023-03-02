<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\ChargeType;
use App\Models\CollectionTransaction;
use App\Models\LoanPenalty;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class ReceivablesPenalty extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1]
    ];

    public $search;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function render(Request $request)
    {
        $filter = $request->filter;

        $penalties = LoanPenalty::where('charge_type', ChargeType::PENALTY)
            ->where('is_submitted', 1)
            ->filterByDate($filter)->orderBy('created_at')->paginate();

        return view('livewire.lending-dashboard.receivables-penalty', compact('penalties'));
    }
}
