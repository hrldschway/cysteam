<?php

namespace App\Http\Livewire\Item\Counterparts;

use App\Models\Item;
use App\Models\ItemCounterpart;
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
            'detachCounterpart'
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function detach(ItemCounterpart $itemCounterpart)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Item Counterpart',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachCounterpart',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['itemCounterpart' => $itemCounterpart->id]
        ]);
    }

    public function detachCounterpart($data)
    {
        if ($itemCounterpart = ItemCounterpart::find(Arr::get($data, 'data.itemCounterpart'))) {

            $itemCounterpart->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item counterpart was successfully detached.',
            ]);
        }
    }

    public function render()
    {
        $itemCounterparts = $this->item->itemCounterparts()
            ->searchItemCounterparts($this->search)
                ->orderByDesc('id')
                    ->paginate();

        return view('livewire.item.counterparts.index', 
            compact('itemCounterparts'));
    }
}
