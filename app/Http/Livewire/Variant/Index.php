<?php

namespace App\Http\Livewire\Variant;

use App\Models\Variant;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function render()
    {
        $variants = Variant::where('name', 'LIKE', '%' . $this->search . '%')->paginate();

        return view('livewire.variant.index', compact('variants'));
    }
}
