<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $pettyCashId;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function confirmDeletePettyCashDisbursement($pettyCashDisbursementId)
    {
        session()->flash('status', 'Petty Cash Disbursement was deleted!');

        PettyCashDisbursement::find($pettyCashDisbursementId)->delete();
    }

    public function confirm($pettyCashDisbursementId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['pettyCashDisbursementId' => $pettyCashDisbursementId]);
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
                                    ->paginate();

        return view('livewire.petty-cashes.show', compact('pettyCash', 'pettyCashDisbursements'));
    }
}
