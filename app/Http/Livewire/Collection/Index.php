<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx\Theme;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $collections = Collection::whereHas('customer', function ($query) {
            $query->searchCustomers($this->search);
        })->where('balance', '>', 0)->paginate();

        return view('livewire.collection.index', compact('collections'));
    }
}
