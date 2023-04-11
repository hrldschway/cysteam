<?php

namespace App\Http\Livewire\AccountReceivables;

use App\Traits\AccountReceivableTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, AccountReceivableTrait;

    public $search;
    public $isLoading = false;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function fetchAccountReceivables()
    {
        $this->isLoading = true;
        $data = $this->accountReceivablesOverview($this->search, 15);
        $this->isLoading = false;

        return $data;
    }

    public function render()
    {
		$getAgingAccountReceivablesSummary = $this->getAgingAccountReceivablesSummary();
		$accountReceivables = $this->fetchAccountReceivables();
        $overallAccountReceivables = $this->accountReceivablesOverview(null, null);

        return view('livewire.account-receivables.index', 
            compact('getAgingAccountReceivablesSummary', 'accountReceivables', 'overallAccountReceivables'));
    }
}
