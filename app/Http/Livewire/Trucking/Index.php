<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'All'],
    ];

    public $search;
    public $selectedStatus = 'All';
    public $startDate;
    public $endDate;
    public $filter;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteTrucking'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->startDate = request()->start ?? null;
        $this->endDate = request()->end ?? null;
        $this->filter = request()->filter ?? null;
    }

    public function delete(Trucking $trucking)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Trucking',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteTrucking',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['trucking' => $trucking->id]
        ]);
    }

    public function deleteTrucking($data)
    {
        if ($trucking = Trucking::find(Arr::get($data, 'data.trucking'))) {

            foreach ($trucking->truckingItems as $truckingItem) {
                $truckingItem->delete();
            }

            $trucking->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The trucking has been deleted.',
            ]);
        }
    }

    public function fetchData()
    {
        $query = Trucking::searchTruckings($this->search)
            ->when($this->startDate && $this->endDate, function($query) {
                $query->whereDate('start_at', '>=', $this->startDate)
                    ->whereDate('start_at', '<=', $this->endDate);
            })->when($this->filter  == 'currentMonth', function($query) {
                $query->whereMonth('created_at', date('m'));
            })->when($this->selectedStatus == 'isClose', function($query){
                $query->where('is_closed', 1);
            })->when($this->selectedStatus == 'isOpen', function($query) {
                $query->where('is_closed', 0);
            })->latest()->paginate();

        return $query;
    }

    public function render()
    {
        $truckings = $this->fetchData();

        return view('livewire.trucking.index', 
            compact('truckings'));
    }
}
