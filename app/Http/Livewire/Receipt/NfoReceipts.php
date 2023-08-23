<?php

namespace App\Http\Livewire\Receipt;

use App\Enums\CartState;
use App\Models\Cart;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class NfoReceipts extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $nfoState;
    public $isDisplay = true;

    public function mount($state)
    {
        $this->nfoState = $state;
    }

    public function displayReceipts()
    {
        $this->isDisplay = !$this->isDisplay;
        $this->resetPage();
    }

    public function render()
    {
        $receipts = Cart::where('nfo_state', $this->nfoState)
            ->where('state', CartState::COMPLETED)
            ->paginate(10);

        return view('livewire.receipt.nfo-receipts', 
            compact('receipts'));
    }
}
