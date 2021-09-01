<?php

namespace App\Http\Livewire\Sizes;

use App\Models\Item;
use App\Models\Size;
use App\Traits\AttachTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Items extends Component
{
    use WithPagination, AttachTrait;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search = null;

    public $sizeId = null;

    public function confirmDelete($sizeId, $itemId)
    {
        session()->flash('status', 'Item was detached!');

        $size = Size::find($sizeId);
        $item = Item::find($itemId);

        $this->detach($size, $item);
    }

    public function confirm($sizeId,$itemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['sizeId' => $sizeId,'itemId' => $itemId]);
    }

    public function mount($sizeId)
    {
        $this->sizeId = $sizeId;
    }

    public function render()
    {
        $size = Size::find($this->sizeId);

        $items = null;

        if($size) {
            $items = $size->items()->when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->paginate();
        }

        return view('livewire.sizes.items', compact('size', 'items'));
    }
}
