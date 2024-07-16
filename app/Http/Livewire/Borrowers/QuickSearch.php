<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\Borrower;
use Livewire\Component;

class QuickSearch extends Component
{
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function view($borrowerId)
    {
        $this->search = '';
        redirect()->route('borrowers.show', $borrowerId);
    }

    public function render()
    {
        $borrowers = Borrower::searchBorrowers($this->search)
            ->paginate(20);

        return view('livewire.borrowers.quick-search', 
            compact('borrowers'));
    }
}
