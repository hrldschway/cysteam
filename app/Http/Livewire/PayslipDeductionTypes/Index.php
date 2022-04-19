<?php

namespace App\Http\Livewire\PayslipDeductionTypes;

use App\Models\PayslipDeductionType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $payslipDeductionTypeId, $name;
    public $isModal = false;
    public $isEditModal = false;
    public $isButtonEnabled = true;

    protected $rules = [
        'name' => ['required']
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->reset('name', 'payslipDeductionTypeId', 'isButtonEnabled');

        $this->isEditModal = false;
        $this->isModal = true;
    }

    public function openEditModal(PayslipDeductionType $payslipDeductionType)
    {
        $this->reset('isButtonEnabled');

        $this->payslipDeductionTypeId = $payslipDeductionType->id;
        $this->name = $payslipDeductionType->name;
        
        $this->isModal = true;
        $this->isEditModal = true;
    }

    public function closeModal()
    {
        $this->isModal = false;
    }

    public function save()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;
        
        $payslipDeductionType = PayslipDeductionType::updateOrCreate(
            ['id' => $this->payslipDeductionTypeId],
            ['name' => $this->validate()['name']]
        );

        $payslipDeductionType->save();

        $this->closeModal();

        $message = $this->isEditModal ? 'updated!' : 'created!';

        session()->flash('message', $payslipDeductionType->name . ' was ' . $message);
    }

    public function confirmDeletePayslipDeductionType(PayslipDeductionType $payslipDeductionType)
    {
        $this->dispatchBrowserEvent('swal:confirmDeletePayslipDeductionType', ['payslipDeductionTypeId' => $payslipDeductionType->id]);
    }

    public function deletePayslipDeductionType(PayslipDeductionType $payslipDeductionType)
    {
        $name = $payslipDeductionType->name;

        session()->flash('errorMessage', $name . ' was deleted!');

        $payslipDeductionType->delete();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $payslipDeductionTypes = PayslipDeductionType::where('name', 'LIKE', '%' . $this->search . '%')->paginate(1);

        return view('livewire.payslip-deduction-types.index', compact('payslipDeductionTypes'));
    }
}
