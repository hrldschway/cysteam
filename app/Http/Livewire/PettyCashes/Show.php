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

    public function mount($pettyCashId)
    {
        $this->pettyCashId = $pettyCashId;
    }

    public function render()
    {
        $pettyCash = PettyCash::find($this->pettyCashId);

        $disbursements = $pettyCash->disbursements()->paginate();

        return view('livewire.petty-cashes.show', compact('pettyCash', 'disbursements'));
    }
}
