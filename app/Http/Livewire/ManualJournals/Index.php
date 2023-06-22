<?php

namespace App\Http\Livewire\ManualJournals;

use App\Models\ManualJournal;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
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
            'refresh' => '$refresh',
            'markAsLocked',
            'markAsUnlocked'
        ];
    }

    public function lock(ManualJournal $manualJournal)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Lock Manual Journal',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markAsLocked',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Lock',
            'reverseButtons' => true,
            'data' => ['manualJournal' => $manualJournal->id]
        ]);
    }

    public function markAsLocked($data)
    {
        if ($manualJournal = ManualJournal::find(Arr::get($data, 'data.manualJournal'))) {
            $manualJournal->is_locked = 1;
            $manualJournal->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The manual journal has been locked.',
            ]);
        }
    }

    public function unlock(ManualJournal $manualJournal)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Unlock Manual Journal',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markAsUnlocked',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Unlock',
            'reverseButtons' => true,
            'data' => ['manualJournal' => $manualJournal->id]
        ]);
    }

    public function markAsUnlocked($data)
    {
        if ($manualJournal = ManualJournal::find(Arr::get($data, 'data.manualJournal'))) {
            $manualJournal->is_locked = 0;
            $manualJournal->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The manual journal has been locked.',
            ]);
        }
    }

    public function render()
    {
        $manualJournals = ManualJournal::searchManualJournals($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.manual-journals.index', compact('manualJournals'));
    }
}
