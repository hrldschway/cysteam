<?php

namespace App\Http\Livewire\Municipality;

use App\Models\Municipality;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $municipalities = Municipality::searchMunicipalities($this->search)->latest()->paginate(15);

        return view('livewire.municipality.index', compact('municipalities'));
    }
}
