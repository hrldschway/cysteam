<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\PettyCash;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $pettyCashId;

    public $search;
    
    public $sortBy = 'unliquidated';

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function mount($pettyCashId)
    {
        $this->pettyCashId = $pettyCashId;
    }

    public function render()
    {
        $pettyCash = PettyCash::find($this->pettyCashId);

        $pettyCashDisbursements = $pettyCash->pettyCashDisbursements()
                                    ->searchPettyCashDisbursements($this->search)
                                    ->orderByDesc('created_at')
                                    ->when($this->sortBy == 'unliquidated', function ($query) {
                                        $query->where('is_liquidated', false);
                                    })->when($this->sortBy == 'liquidated', function ($query) {
                                        $query->where('is_liquidated', true);
                                    })->paginate();

        return view('livewire.petty-cashes.show', compact('pettyCash', 'pettyCashDisbursements'));
    }
}
