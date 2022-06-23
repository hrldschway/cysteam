<?php

namespace App\Http\Livewire\Deduction;

use App\Enums\DeductionType;
use App\Models\Customer;
use App\Models\Deduction;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $deductionId;

    public $customer_id, $deduction_type, $amount, $description;

    public $deductionTypes;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'customer_id' => ['required'],
            'deduction_type' => ['bail', 'required', new EnumValue(DeductionType::class)],
            'amount' => ['numeric', 'required', 'gt:0'],
            'description' => ['nullable']
        ];
    }

    protected $validationAttributes = [
        'customer_id' => 'customer'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'customer_id',
            'deduction_type',
            'amount',
            'description',
            'deductionId',
            'isButtonEnabled'
        ]);
    }

    public function getCustomers()
    {
        $this->dispatchBrowserEvent('load-customers');
    }

    public function openCreateModal()
    {
        $this->getCustomers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
        }

        if ($this->deduction_type) {
            $this->dispatchBrowserEvent('reset-selected-deduction-type');
        }

        $this->resetForm();
        $this->isModal = false;
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

       Deduction::updateOrCreate([
            'id' => $this->deductionId,
            'customer_id' => $this->customer_id,
            'deduction_type' => $this->deduction_type,
            'amount' => $this->amount,
            'description' => $this->description,
        ]);

        session()->flash('message', $this->deductionId ? 'Deduction was updated.' : 'Deduction was created.');

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function updatedSearch()
    {
        return $this->resetPage();
    }

    public function render()
    {
        $customers = Customer::whereHas('deductions')->searchCustomers($this->search)->paginate();

        $this->deductionTypes = DeductionType::getValues();

        return view('livewire.deduction.index', compact('customers'));
    }
}
