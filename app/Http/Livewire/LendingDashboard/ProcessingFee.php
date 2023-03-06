<?php

namespace App\Http\Livewire\LendingDashboard;

use App\Enums\LoanDeductionType;
use App\Models\LoanDeduction;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class ProcessingFee extends Component
{
    use WithPagination;

    protected $queryString = [
        'page' => ['except' => 1]
    ];

    public function updated()
    {
        $this->resetPage();
    }

    public function render(Request $request)
    {
        $filter = $request->filter;

        $processingFees = LoanDeduction::where('loan_deduction_type', LoanDeductionType::LOAN_PROCESSING)
            ->filterByDate($filter)->orderBy('created_at')
            ->paginate();;
        return view('livewire.lending-dashboard.processing-fee', compact('processingFees'));
    }
}
