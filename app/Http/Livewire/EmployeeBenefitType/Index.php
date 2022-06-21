<?php

namespace App\Http\Livewire\EmployeeBenefitType;

use App\Models\EmployeeBenefitType;
use App\Models\Payable;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $employeeBenefitTypeId;

    public $name, $description;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'description' => ['nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset(['name', 'description', 'employeeBenefitTypeId', 'isButtonEnabled']);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
    }

    public function openEditModal($employeeBenefitTypeId)
    {
        $this->reset('isButtonEnabled');

        $employeeBenefitType = EmployeeBenefitType::find($employeeBenefitTypeId);
        $this->employeeBenefitTypeId = $employeeBenefitTypeId;

        $this->name = $employeeBenefitType->name;
        $this->description = $employeeBenefitType->description;

        $this->isModal = true;
    }

    public function confirmDelete($employeeBenefitTypeId)
    {
        session()->flash('message', 'Employee Benefit Type was deleted!');

        $employeeBenefitType = EmployeeBenefitType::find($employeeBenefitTypeId);

        $payable = $employeeBenefitType->payable;

        if ($payable && $payable->payableTransactions->isEmpty()) {
            $payable->delete();
        }

        $employeeBenefitType->delete();
    }

    public function confirm($employeeBenefitTypeId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['employeeBenefitTypeId' => $employeeBenefitTypeId]);
    }

    public function store()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $employeeBenefitType = EmployeeBenefitType::updateOrCreate(['id' => $this->employeeBenefitTypeId], [
            'name' => $this->name,
            'description' => $this->description,
        ]);

        if (!$employeeBenefitType->payable) {
            $payable = Payable::firstOrNew([
                'partner_type' => get_class($employeeBenefitType),
                'partner_id' => $employeeBenefitType->id,
            ]);
    
            $payable->balance = $payable->balance ?? 0;
            $payable->last_payment = $payable->last_payment ?? 0;
            $payable->last_payment_at = $payable->last_payment_at ?? null;
            $payable->save();
        }

        session()->flash('message', $this->employeeBenefitTypeId ? 'Employee Benefit Type was updated.' : 'Employee Benefit Type was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $employeeBenefitTypes = EmployeeBenefitType::searchEmployeeBenefitTypes($this->search)->latest()->paginate();

        return view('livewire.employee-benefit-type.index', compact('employeeBenefitTypes'));
    }
}
