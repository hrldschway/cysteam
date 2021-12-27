<?php

namespace App\Http\Livewire\Tables;

use App\Models\Table;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getTables()
    {
        $tables = Table::query();

        if ($this->search) {
            $tables->where('name', 'LIKE', '%' . $this->search . '%');
        }

        return $tables->paginate();
    }

    public function render()
    {
        $tables = $this->getTables();

        return view('livewire.tables.index', compact('tables'));
    }
}
