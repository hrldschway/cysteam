<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\EndingInventory;
use App\Models\Inventory;
use App\Models\ReceiptEntry;
use App\Models\GeneralInventory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $endingInventories = EndingInventory::orderByDesc('requested_at')->paginate();

        return view('livewire.ending-inventories.index', compact('endingInventories'));
    }
}
