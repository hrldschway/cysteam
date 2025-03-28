<?php

namespace App\Http\Livewire\LoanFunds\Transactions;

use App\Models\LoanFund;
use App\Models\LoanFundTransaction;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $loanFund;
    public $search = '';
    public $typeFilter = '';
    public $dateFilter = '';
    public $totalCredits;
    public $totalDebits;
    public $transactionCount;

    protected $queryString = ['search', 'typeFilter', 'dateFilter'];

    public function mount($loanFundId)
    {
        $this->loanFund = LoanFund::find($loanFundId);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingTypeFilter()
    {
        $this->resetPage();
    }
    
    public function updatingDateFilter()
    {
        $this->resetPage();
    }

    public function calculateStatistics()
    {
        $query = LoanFundTransaction::where('loan_fund_id', $this->loanFund->id);
        
        $this->totalCredits = $query->clone()->credits()->sum('amount');
        $this->totalDebits = $query->clone()->debits()->sum('amount');
        $this->transactionCount = $query->clone()->count();
    }

    public function render()
    {
        $query = LoanFundTransaction::where('loan_fund_id', $this->loanFund->id);
        
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function ($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }
        
        if (!empty($this->typeFilter)) {
            if ($this->typeFilter === 'credit') {
                $query->credits();
            } elseif ($this->typeFilter === 'debit') {
                $query->debits();
            }
        }
        
        if (!empty($this->dateFilter)) {
            $now = Carbon::now();
            
            if ($this->dateFilter === 'today') {
                $query->whereDate('created_at', $now->toDateString());
            } elseif ($this->dateFilter === 'week') {
                $query->whereBetween('created_at', [
                    $now->copy()->startOfWeek()->toDateString(),
                    $now->copy()->endOfWeek()->toDateString(),
                ]);
            } elseif ($this->dateFilter === 'month') {
                $query->whereMonth('created_at', $now->month)
                     ->whereYear('created_at', $now->year);
            } elseif ($this->dateFilter === 'last_2_months') {
                $query->whereBetween('created_at', [
                    $now->copy()->subMonths(2)->startOfDay()->toDateTimeString(),
                    $now->copy()->endOfDay()->toDateTimeString(),
                ]);
            } elseif ($this->dateFilter === 'last_3_months') {
                $query->whereBetween('created_at', [
                    $now->copy()->subMonths(3)->startOfDay()->toDateTimeString(),
                    $now->copy()->endOfDay()->toDateTimeString(),
                ]);
            }
        }
        
        $transactions = $query->orderByDesc('id')->paginate(10);
        
        $this->calculateStatistics();
        
        return view('livewire.loan-funds.transactions.index', [
            'transactions' => $transactions,
        ]);
    }
}
