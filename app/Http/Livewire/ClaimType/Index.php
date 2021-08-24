<?php

namespace App\Http\Livewire\ClaimType;

use App\Models\ClaimType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }
    public function render()
    {
        $claimTypes = ClaimType::searchClaimTypes($this->search)->latest()->paginate();

        return view('livewire.claim-type.index', compact('claimTypes'));
    }
}
