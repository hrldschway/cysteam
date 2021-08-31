<?php

namespace App\Http\Livewire\AccountTitle;

use App\Models\AccountTitle;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $accountTitles = AccountTitle::searchAccountTitles($this->search)->latest()->paginate();

        return view('livewire.account-title.index', compact('accountTitles'));
    }
}
