<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\WorkingStatus;
use App\Models\Borrower;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $borrowerId;

    public $customer_id, $mobile_number, $email, $date_of_birth, $landline_number, $working_status, $description;

    public $customers;

    public $selectedCustomer;

    public $workingStatuses;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'customer_id' => ['required'],
            'mobile_number' => ['numeric', 'required'],
            'email' => ['nullable', 'email'],
            'date_of_birth' => ['date'],
            'landline_number' => ['numeric', 'nullable'],
            'working_status' => ['bail', 'required', new EnumValue(WorkingStatus::class)],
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
            'date_of_birth',
            'mobile_number',
            'email',
            'landline_number',
            'working_status',
            'description',
            'borrowerId',
            'customers',
            'isButtonEnabled',
            'selectedCustomer'
        ]);
    }

    public function getCustomers()
    {
        $this->dispatchBrowserEvent('load-customers');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getCustomers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;

        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
        }

        if ($this->working_status) {
            $this->dispatchBrowserEvent('reset-selected-working-status');
        }

        $this->resetForm();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $borrower = Borrower::updateOrCreate(['id' => $this->borrowerId],[
            
            'customer_id' => $validated['customer_id'],
            'mobile_number' => $validated['mobile_number'],
            'email' => $validated['email'],
            'landline_number' => $validated['landline_number'],
            'working_status' => $validated['working_status'],
            'description' => $validated['description'],
        ]);

        $borrower->date_of_birth = $this->date_of_birth;
        $borrower->save();

        session()->flash('message', $this->borrowerId ? 'Borrower was updated.' : 'Borrower was created.');

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function confirmDelete($borrowerId)
    {
        session()->flash('message', 'Borrower was deleted!');

        Borrower::find($borrowerId)->delete();
    }

    public function confirm($borrowerId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['borrowerId' => $borrowerId]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $borrowers = Borrower::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->orderBy('id', 'DESC')->paginate();

        $this->workingStatuses = WorkingStatus::getValues();

        return view('livewire.borrowers.index', compact('borrowers'));
    }
}
