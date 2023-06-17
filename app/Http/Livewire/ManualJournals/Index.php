<?php

namespace App\Http\Livewire\ManualJournals;

use App\Models\ManualJournal;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    
    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function render()
    {
        $manualJournals = ManualJournal::searchManualJournals($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.manual-journals.index', compact('manualJournals'));
    }
}
