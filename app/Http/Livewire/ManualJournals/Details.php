<?php

namespace App\Http\Livewire\ManualJournals;

use App\Models\ManualJournal;
use Livewire\Component;

class Details extends Component
{
    public $manualJournal;

    public function mount($manualJournalId)
    {
        $this->manualJournal = ManualJournal::find($manualJournalId);
    }

    public function render()
    {
        return view('livewire.manual-journals.details');
    }
}
