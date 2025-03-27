<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\Borrower;
use Livewire\Component;

class BorrowerSavingsAccounts extends Component
{
    protected $queryString = [
        'tab' => ['except' => 'savings-accounts']
    ];

    public $tab = 'savings-accounts';
    public $borrower;

    public function mount($borrowerId)
    {
        $this->borrower = Borrower::find($borrowerId);
    }

    public function changeTab($tab)
    {
        $this->tab = $tab;
    }

    public function render()
    {
        return view('livewire.borrowers.borrower-savings-accounts');
    }
}
