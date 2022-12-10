<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\Borrower;
use App\Models\Collateral as ModelsCollateral;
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

    public function confirmDelete($collateralId)
    {
        session()->flash('message', 'Collateral was deleted!');

        $collateral = ModelsCollateral::find($collateralId);
        if ($collateral->source) {
            $collateral->source()->delete();
        }
        $collateral->delete();
    }

    public function confirm($collateralId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['collateralId' => $collateralId]);
    }

    public function render()
    {
        $borrower = Borrower::find($this->borrowerId);

        $collaterals = $borrower->collaterals($this->search)->latest()->paginate(15);

        return view('livewire.borrowers.collateral', compact('collaterals'));
    }
}
