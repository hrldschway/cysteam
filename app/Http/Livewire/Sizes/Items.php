<?php

namespace App\Http\Livewire\Sizes;

use App\Models\Item;
use App\Models\Size;
use Livewire\Component;
use Livewire\WithPagination;

class Items extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search = null;

    public $sizeId = null;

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
