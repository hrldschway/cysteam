<?php

namespace App\Http\Livewire\Shelves;

use App\Models\Shelve;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteShelf'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Shelve $shelve)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Shelf',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteShelf',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['shelve' => $shelve->id]
        ]);
    }

    public function deleteShelf($data)
    {
        if ($shelve = Shelve::find(Arr::get($data, 'data.shelve'))) {
            $shelve->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The shelf has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $shelves = Shelve::searchShelves($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.shelves.index', 
            compact('shelves'));
    }
}
