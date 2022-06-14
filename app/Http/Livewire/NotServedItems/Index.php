<?php

namespace App\Http\Livewire\NotServedItems;

use App\Models\NotServedItem;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $notServedItems = NotServedItem::with('item')
            ->select('item_id', DB::raw('count(*) as total'))
            ->searchNotServedItems($this->search)
            ->whereDate('created_at' , '>=', $this->startDate)
            ->whereDate('created_at' , '<=', $this->endDate)
            ->groupBy('item_id')->paginate();

        return view('livewire.not-served-items.index', compact('notServedItems'));
    }
}
