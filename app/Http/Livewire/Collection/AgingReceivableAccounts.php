<?php

namespace App\Http\Livewire\Collection;

use App\Traits\AccountReceivableTrait;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class AgingReceivableAccounts extends Component
{
    use CustomWithPagination, AccountReceivableTrait;

    protected $paginationTheme = 'bootstrap';
    protected $querytString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1]
    ];

    public $search;
    public $from, $to;

    public function mount($from, $to = null)
    {
        $this->from = $from;
        if (!is_null($to)) {
            $this->to = $to;
        }
    }

    public function render()
    {
        $transactions = $this->getAccountReceivablesPastDueDays(
            $this->search, 
            $this->from, 
            $this->to,
            15
        );

        return view('livewire.collection.aging-receivable-accounts', 
            compact('transactions'));
    }
}
