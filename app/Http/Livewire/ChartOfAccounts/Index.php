<?php

namespace App\Http\Livewire\ChartOfAccounts;

use App\Models\ChartOfAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function render()
    {
        $chartOfAccounts = ChartOfAccount::SearchChartOfAccounts($this->search)->paginate();

        return view('livewire.chart-of-accounts.index', compact('chartOfAccounts'));
    }
}
