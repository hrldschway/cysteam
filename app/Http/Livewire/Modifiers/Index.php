<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Modifier;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteModifier'
        ];
    } 
    
    public function updatedSearch()
    {
        $this->resetPage();
    }
    
    public function delete(Modifier $modifier)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Modifier',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteModifier',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['modifier' => $modifier->id]
        ]);
    }

    public function deleteModifier($data)
    {
        if ($modifier = Modifier::find(Arr::get($data, 'data.modifier'))) {
            $modifier->delete();

            foreach ($modifier->modifierItems as $modifierItem) {
                $modifierItem->delete();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The modifier has been deleted.',
            ]);
        }
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $modifiers = Modifier::where('name', 'LIKE', '%' . $this->search . '%')
            ->orderByDesc('id')->paginate();

        return view('livewire.modifiers.index', compact('modifiers'));
    }
}
