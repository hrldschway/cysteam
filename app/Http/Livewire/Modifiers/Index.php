<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Modifier;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function render()
    {
        $modifiers = Modifier::where('name', 'LIKE', '%' . $this->search . '%')->paginate();

        return view('livewire.modifiers.index', compact('modifiers'));
    }
}
