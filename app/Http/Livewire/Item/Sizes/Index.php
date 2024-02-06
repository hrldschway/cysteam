<?php

namespace App\Http\Livewire\Item\Sizes;

use App\Models\Item;
use App\Models\Size;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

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
            'detachSize'
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function detach(Size $size)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Item Size',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachSize',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['size' => $size->id]
        ]);
    }

    public function detachSize($data)
    {
        if ($size = Size::find(Arr::get($data, 'data.size'))) {

            $this->item->sizes()->detach($size->id);

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item size was successfully detached.',
            ]);
        }
    }

    public function render()
    {
        $itemSizes = $this->item->sizes()
            ->searchSizes($this->search)
                ->paginate();

        return view('livewire.item.sizes.index', 
            compact('itemSizes'));
    }
}
