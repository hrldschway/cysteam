<?php

namespace App\Http\Livewire\LoanPromissoryNote;

use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'bootstrap';

    protected $pageName = 'promissoryNotePage';

    public $loanId;

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }
    
    public function render()
    {
        return view('livewire.loan-promissory-note.index');
    }
}
