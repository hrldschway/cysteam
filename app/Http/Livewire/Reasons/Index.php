<?php

namespace App\Http\Livewire\Reasons;

use App\Models\Reason;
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

    public function getReasons()
    {
        $reasons = Reason::query();

        if ($this->search) {
            $reasons->where('title', 'LIKE', '%' . $this->search . '%');
        }

        return $reasons->paginate();
    }

    public function render()
    {
        $reasons = $this->getReasons();

        return view('livewire.reasons.index', compact('reasons'));
    }
}
