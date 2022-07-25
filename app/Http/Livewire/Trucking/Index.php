<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'all'],
    ];

    public $search;

    public $selectedStatus;

    public $isModal = false;

    public $truckingId;

    public $name, $details, $start_at, $end_at;

    public $startDate, $endDate, $filter;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'details' => ['bail', 'nullable'],
            'start_at' => ['bail', 'required', 'date'],
            'end_at' => ['bail', 'required', 'date', 'after_or_equal:start_at']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->details = '';
        $this->start_at = '';
        $this->end_at = '';
        $this->truckingId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Trucking::updateOrCreate(['id' => $this->truckingId], [
            'name' => $this->name,
            'details' => $this->details,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at
        ]);

        session()->flash('message', $this->truckingId ? 'Trucking was updated.' : 'Trucking was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($truckingId)
    {
        $trucking = Trucking::find($truckingId);
        $this->truckingId = $truckingId;

        $this->name = $trucking->name;
        $this->details = $trucking->details;
        $this->start_at = Carbon::parse($trucking->start_at)->format('Y-m-d');
        $this->end_at = Carbon::parse($trucking->end_at)->format('Y-m-d');

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($truckingId)
    {
        session()->flash('message', 'Trucking was deleted!');

        Trucking::find($truckingId)->delete();
    }

    public function confirm($truckingId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['truckingId' => $truckingId]);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->startDate = request()->start ?? null;
        $this->endDate = request()->end ?? null;
        $this->filter = request()->filter ?? null;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render(Request $request)
    {
        $truckings = Trucking::searchTruckings($this->search)
                    ->when($this->startDate && $this->endDate, function($query) {
                        $query->whereDate('start_at', '>=', $this->startDate)
                            ->whereDate('start_at', '<=', $this->endDate);
                    })->when($this->filter  == 'currentMonth', function($query) {
                        $query->whereMonth('created_at', date('m'));
                    })->when($this->selectedStatus == 'isClose', function($query){
                        $query->where('is_closed', 1);
                    })->when($this->selectedStatus == 'isOpen', function($query) {
                        $query->where('is_closed', 0);
                    })->latest()->paginate(15);

        return view('livewire.trucking.index', compact('truckings'));
    }
}
