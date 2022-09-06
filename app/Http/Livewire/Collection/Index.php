<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\Debt;
use Livewire\Component;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx\Theme;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $selectedFilter = 'All';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedFilter' => ['except' => '']
    ];

    public $search;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $inprogressDebtsCount = Debt::where('is_submitted', 0)->count();

        $collections = Collection::whereHas('customer', function ($query) {
            $query->searchCustomers($this->search);
        })->whereHas('collectionTransactions')
        ->when($this->selectedFilter == 'unpaid', function($query){
            $query->where('balance', '>', 0);
        })->when($this->selectedFilter == 'paid', function($query){
            $query->where('balance', '=', 0);
        })->paginate();

        return view('livewire.collection.index', compact('collections', 'inprogressDebtsCount'));
    }
}
