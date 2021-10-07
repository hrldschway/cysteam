<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Modifier;
use Livewire\Component;
use Livewire\WithPagination;

class ModifierItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $modifierId;
    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($modifierId)
    {
        $this->modifierId = $modifierId;
    }

    public function render()
    {
        $modifier = Modifier::find($this->modifierId);

        $modifierItems = $modifier->modifierItems()->paginate();
        // dd($modifierItems);

        return view('livewire.modifiers.modifier-item', compact('modifier', 'modifierItems'));
    }
}
