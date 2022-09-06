<?php

namespace App\Http\Livewire\Debts\DebtItems;

use App\Models\Item;
use Livewire\Component;

class Create extends Component
{
    public function render()
    {
        return view('livewire.debts.debt-items.create', compact('items'));
    }
}
