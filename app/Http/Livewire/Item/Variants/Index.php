<?php

namespace App\Http\Livewire\Item\Variants;

use App\Models\Item;
use App\Models\ItemVariant;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $item;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteItemVariant'
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(ItemVariant $itemVariant)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Item Variant',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteItemVariant',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['itemVariant' => $itemVariant->id]
        ]);
    }

    public function deleteItemVariant($data)
    {
        if ($itemVariant = ItemVariant::find(Arr::get($data, 'data.itemVariant'))) {
            $itemVariant->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item variant has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $itemVariants = $this->item->itemVariants()
            ->searchItemVariants($this->search)
                ->paginate();

        return view('livewire.item.variants.index', 
            compact('itemVariants'));
    }
}
