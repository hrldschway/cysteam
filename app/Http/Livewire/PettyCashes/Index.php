<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\PettyCash;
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

    public $search;

    public $sortBy = 'all';

    public $startDate;

    public $endDate;

    public $filter;

    public function updatingSearch()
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
        $pettyCashes = PettyCash::searchPettyCashes($this->search)
                        ->whereDate('created_at', '>=', $this->startDate)
                        ->whereDate('created_at', '<=', $this->endDate)
                        ->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                            $query->orderBy('created_at', $this->sortBy);
                        })->paginate();

        return view('livewire.petty-cashes.index', compact('pettyCashes'));
    }
}
