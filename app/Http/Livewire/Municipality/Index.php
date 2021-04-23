<?php

namespace App\Http\Livewire\Municipality;

use App\Models\Municipality;
use Livewire\Component;

class Index extends Component
{
    public $search;

    public function render()
    {
        $municipalities = Municipality::searchMunicipalities($this->search)->latest()->paginate(15);

        return view('livewire.municipality.index', compact('municipalities'));
    }
}
