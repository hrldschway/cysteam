<?php

namespace App\Http\Livewire\Receipt\NfoBoard;

use App\Enums\NetworkFlowOperationType;
use Livewire\Component;

class Types extends Component
{
    public $perPage = 10;

    public function loadMore()
    {
        $this->perPage += 10;
    }

    public function render()
    {
        $states = NetworkFlowOperationType::getValues();

        return view('livewire.receipt.nfo-board.types', 
            compact('states'));
    }
}
