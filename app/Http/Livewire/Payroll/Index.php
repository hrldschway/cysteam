<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payroll;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $payrollId;

    public $name, $start_at, $end_at, $description;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'start_at' => ['date', 'required'],
            'end_at' => ['date', 'required', 'after_or_equal:start_at'],
            'description' => ['nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->start_at = '';
        $this->end_at = '';
        $this->description = '';
        $this->payrollId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Payroll::updateOrCreate(['id' => $this->payrollId], [
            'name' => $this->name,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'description' => $this->description
        ]);

        session()->flash('message', $this->payrollId ? 'Payroll was updated.' : 'Payroll was created.');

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

    public function openEditModal($payrollId)
    {
        $payroll = Payroll::find($payrollId);
        $this->payrollId = $payrollId;

        $this->name = $payroll->name;
        $this->start_at = $payroll->start_at;
        $this->end_at = $payroll->end_at;
        $this->description = $payroll->description;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($payrollId)
    {
        session()->flash('message', 'Payroll was deleted!');

        Payroll::find($payrollId)->delete();
    }

    public function confirm($payrollId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['payrollId' => $payrollId]);
    }

    public function render()
    {
        $payrolls = Payroll::searchPayrolls($this->search)->latest()->paginate();

        return view('livewire.payroll.index', compact('payrolls'));
    }
}
