<?php

namespace App\Http\Livewire\Sizes;

use App\Models\Size;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search = null;

    public function updatedSearch()
    {
        $this->reset('page');
    }

    public function render()
    {
        $sizes = Size::when($this->search, function($query) {
            $query->where('name', 'LIKE', '%' . $this->search . '%');
        })->paginate(1);
        
        return view('livewire.sizes.index', compact('sizes'));
    }
}
