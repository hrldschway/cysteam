<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\PettyCash;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'desc'],
    ];

    public $search;
    public $sortBy = 'desc';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePettyCash'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(PettyCash $pettyCash)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Petty Cash',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePettyCash',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['pettyCash' => $pettyCash->id]
        ]);
    }

    public function deletePettyCash($data)
    {
        if ($pettyCash = PettyCash::find(Arr::get($data, 'data.pettyCash'))) {

            foreach ($pettyCash->pettyCashDisbursements as $pettyCashDisbursement) {
                $pettyCashDisbursement->delete();
            }

            $pettyCash->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The petty cash has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $pettyCashes = PettyCash::searchPettyCashes($this->search)
            ->orderBy('created_at', $this->sortBy)
            ->paginate();

        return view('livewire.petty-cashes.index', 
            compact('pettyCashes'));
    }
}
