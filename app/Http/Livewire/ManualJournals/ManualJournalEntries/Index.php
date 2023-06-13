<?php

namespace App\Http\Livewire\ManualJournals\ManualJournalEntries;

use App\Models\ManualJournal;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $manualJournal;

    public function mount($manualJournalId)
    {
        $this->manualJournal = ManualJournal::find($manualJournalId);
    }

    public function render()
    {
        $manualJournalEntries = $this->manualJournal->manualJournalEntries()
            ->searchManualJournalEntries($this->search, $this->manualJournal->partner_type)
                ->orderBy('id')->paginate();

        return view('livewire.manual-journals.manual-journal-entries.index', 
            compact('manualJournalEntries'));
    }
}
