<?php

namespace App\Http\Livewire\Barangay;

use App\Models\Barangay;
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
        $barangays = Barangay::searchBarangays($this->search)->orderBy('name')->paginate(15);

        return view('livewire.barangay.index', compact('barangays'));
    }
}
