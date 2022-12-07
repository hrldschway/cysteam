<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\Borrower;
use Livewire\Component;
use Livewire\WithPagination;

class Collateral extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $borrowerId;

    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;
    }

    public function render()
    {
        $borrower = Borrower::find($this->borrowerId);

        $collaterals = $borrower->collaterals($this->search)->latest()->paginate(15);

        return view('livewire.borrowers.collateral', compact('collaterals'));
    }
}
