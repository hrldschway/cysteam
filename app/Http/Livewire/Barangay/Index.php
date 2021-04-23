<?php

namespace App\Http\Livewire\Barangay;

use App\Models\Barangay;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function render()
    {
        $barangays = Barangay::searchBarangays($this->search)->latest()->paginate(15);

        return view('livewire.barangay.index', compact('barangays'));
    }
}
