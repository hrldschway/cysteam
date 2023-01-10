<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\File;
use App\Models\Loan;
use Livewire\Component;
use Livewire\WithPagination;

class LoanfilesIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

	protected $queryString = [
		'page' => ['except' => 1],
		'search' => ['except' => '']
	];

    public $borrowerId;

    public $search;

    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;
    }

    public function render()
    {
        $loanIds = Loan::select('id')->where('borrower_id', $this->borrowerId)->pluck('id');

        $loanFiles = File::searchFiles($this->search)->where('file_type', Loan::class)
            ->whereIn('file_id', $loanIds)->latest()->paginate();

        return view('livewire.borrowers.loanfiles-index', compact('loanFiles'));
    }
}
