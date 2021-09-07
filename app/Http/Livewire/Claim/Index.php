<?php

namespace App\Http\Livewire\Claim;

use App\Models\Claim;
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
        $claims = Claim::searchClaims($this->search)->latest()->paginate();

        return view('livewire.claim.index', compact('claims'));
    }
}
