<?php

namespace App\Http\Livewire\Receipt;

use App\Enums\NetworkFlowOperationType;
use Livewire\Component;

class NfoListView extends Component
{
    public function render()
    {
        $states = NetworkFlowOperationType::getValues();

        return view('livewire.receipt.nfo-list-view', 
            compact('states'));
    }
}
