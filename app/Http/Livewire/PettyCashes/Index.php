<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\PettyCash;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public $sortBy = 'all';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDeletePettyCash($pettyCashId)
    {
        session()->flash('status', 'Petty Cash was deleted!');

        PettyCash::find($pettyCashId)->delete();
    }

    public function confirm($pettyCashId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['pettyCashId' => $pettyCashId]);
    }

    public function render()
    {
        $pettyCashes = PettyCash::searchPettyCashes($this->search)
                        ->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                            $query->orderBy('created_at', $this->sortBy);
                        })->orderByDesc('created_at')
                        ->paginate();

        return view('livewire.petty-cashes.index', compact('pettyCashes'));
    }
}
