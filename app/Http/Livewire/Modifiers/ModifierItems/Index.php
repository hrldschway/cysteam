<?php

namespace App\Http\Livewire\Modifiers\ModifierItems;

use App\Models\Modifier;
use App\Models\ModifierItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $modifier;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteModifierItem'
        ];
    }

    public function mount($modifierId)
    {
        $this->modifier = Modifier::find($modifierId);
    }

    public function delete(ModifierItem $modifierItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Modifier Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteModifierItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['modifierItem' => $modifierItem->id]
        ]);
    }

    public function deleteModifierItem($data)
    {
        if ($modifierItem = ModifierItem::find(Arr::get($data, 'data.modifierItem'))) {
            $modifierItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The modifier item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $modifierItems = $this->modifier->modifierItems()
            ->searchModifierItems($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.modifiers.modifier-items.index', 
            compact('modifierItems'));
    }
}
