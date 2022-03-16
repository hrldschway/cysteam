<?php

namespace App\Http\Livewire\Overtime;

use App\Models\Overtime;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $search;
    public $title, $rate, $overtimeId;
    public $isModal = false;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'rate' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset(['title', 'rate', 'overtimeId', 'isButtonEnabled']);
    }

    public function openCreateModal()
    {
        $this->resetForm();

        $this->isModal = true;
    }

    public function closeModal()
    {
        $this->isModal = false;
    }

    public function openEditModal(Overtime $overtime)
    {
        $this->resetForm();
        
        $this->overtimeId = $overtime->id;
        $this->title = $overtime->title;
        $this->rate = $overtime->rate;
        
        $this->isModal = true;
    }

    public function store()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

       Overtime::updateOrCreate(
            ['id' => $this->overtimeId],
            [
                'title' => $this->validate()['title'],
                'rate' => $this->validate()['rate']
            ]
        );

        session()->flash(
            'message', $this->overtimeId ? 'Overtime was updated!' : 'Overtime was added!'
        );

        $this->isButtonEnabled = false;

        $this->closeModal();
    }

    public function confirmDelete(Overtime $overtime)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['overtimeId' => $overtime->id]);
    }

    public function deleteOvertime(Overtime $overtime)
    {
        $overtime->delete();
        
        session()->flash('message', 'Overtime was deleted!');
    }
    
    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $overtimes = Overtime::when($this->search, function ($query) {
            $query->where('title', 'LIKE', '%' . $this->search . '%');
        })->paginate();

        return view('livewire.overtime.index', compact('overtimes'));
    }
}
