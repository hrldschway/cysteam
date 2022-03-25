<?php

namespace App\Http\Livewire\EmployeeRates;

use App\Enums\EmployeeType;
use App\Enums\PayType;
use App\Models\EmployeeRate;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $employeeRateId;

    public $name, $employee_type, $salary_rate, $pay_type;

    public $employeeTypes, $payTypes;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'employee_type' => ['bail', 'required', new EnumValue(EmployeeType::class)],
            'salary_rate' => ['numeric', 'required', 'gt:0'],
            'pay_type' => ['bail', 'required', new EnumValue(PayType::class)]
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'employee_type',
            'salary_rate',
            'pay_type',
            'employeeRateId'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();

        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->employee_type) {
            $this->dispatchBrowserEvent('reset-selected-employee-type');
        }

        if ($this->pay_type) {
            $this->dispatchBrowserEvent('reset-selected-pay-type');
        }
        
        $this->resetForm();
        $this->isModal = false;
    }

    public function openEditModal($employeeRateId)
    {
        $employeeRate = EmployeeRate::find($employeeRateId);
        $this->$employeeRateId = $employeeRateId;
        
        $this->name = $employeeRate->name;
        $this->employee_type = $employeeRate->employee_type;
        $this->salary_rate = $employeeRate->salary_rate;
        $this->pay_type = $employeeRate->pay_type;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

       EmployeeRate::updateOrCreate([
            'id' => $this->employeeRateId,
            'name' => $this->name,
            'employee_type' => $this->employee_type,
            'salary_rate' => $this->salary_rate,
            'pay_type' => $this->pay_type,
        ]);

        session()->flash('message', $this->employeeRateId ? 'Employee Rate was updated.' : 'Employee Rate was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($employeeRateId)
    {
        session()->flash('message', 'Employee Rate was deleted!');

        EmployeeRate::find($employeeRateId)->delete();
    }

    public function confirmDeleteEmployeeRate($employeeRateId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteEmployeeRate', ['employeeRateId' => $employeeRateId]);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
    
    public function render()
    {
        $employeeRates = EmployeeRate::searchEmployeeRates($this->search)->latest()->paginate();

        $this->employeeTypes = EmployeeType::getValues();

        $this->payTypes = PayType::getValues();

        return view('livewire.employee-rates.index', compact('employeeRates'));
    }
}
