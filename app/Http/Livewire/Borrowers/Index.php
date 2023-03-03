<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\WorkingStatus;
use App\Exports\Borrowers\BorrowerLoanExport;
use App\Models\Borrower;
use App\Models\BorrowerGroup;
use App\Models\Customer;
use App\Models\Loan;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $borrowerId;

    public $customer_id, $working_status, $description;

    public $customers;

    public $selectedCustomer;

    public $workingStatuses;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'customer_id' => ['bail', 'required', function ($attribute, $value, $fail) {
                if ($this->checkIfExistsInPivotTable($value)) {
                    $fail('The customer already has a borrower profile.');
                }
            }],
            'working_status' => ['bail', 'required', new EnumValue(WorkingStatus::class)],
            'description' => ['bail', 'nullable']
        ];
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function checkIfCanImportBorrowers()
    {
        if (env('BORROWER_IMPORT')) {
            $this->emit('openModal', 'borrowers.import');
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "You don't have permission to import borrowers.",
                'timerProgressBar' => true,
            ]);
        }
    }

    public function checkIfCanImportBorrowerLoans()
    {
        if (env('BORROWER_IMPORT')) {
            $this->emit('openModal', 'borrowers.import-borrower-loans');
        } elseif ($hasNoBorrower = Borrower::doesntExist()) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "Upload the list of borrowers first.",
                'timerProgressBar' => true,
            ]);
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "You don't have permission to import borrower loans.",
                'timerProgressBar' => true,
            ]);
        }
    }

    public function checkIfCanImportLoanAmortizations()
    {
        if (env('BORROWER_IMPORT')) {
            $this->emit('openModal', 'borrowers.import-loan-amortizations');
        } elseif ($hasNoLoan = Loan::doesntExist()) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "Upload the list of loans first.",
                'timerProgressBar' => true,
            ]);
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "You don't have permission to import loan amortizations.",
                'timerProgressBar' => true,
            ]);
        }
    }

    public function exportBorrowerLoans()
    {
        return new BorrowerLoanExport();
    }

    public function checkIfExistsInPivotTable($customerId)
    {
        return Borrower::where('customer_id', $customerId)->exists();
    }

    public function updatedCustomerId()
    {
        $this->validate([
            'customer_id' => [
                function ($attribute, $value, $fail) {
                    if ($this->checkIfExistsInPivotTable($value)) {
                        $fail('The customer already has a borrower profile.');
                    }
                }
            ]
        ]);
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

        $borrower = Borrower::updateOrCreate(
            ['id' => $this->borrowerId],
            [
                'customer_id' => $validated['customer_id'],
                'working_status' => $validated['working_status'],
                'description' => $validated['description'],
            ]
        );

        $customer = Customer::find($borrower->customer_id);

        if ($customer->company) {
            $companyExists = DB::table('borrower_groups')
                ->where('title', $customer->company)
                ->exists();

            if (!$companyExists) {
                $borrowerGroup = new BorrowerGroup();
                $borrowerGroup->title = $customer->company;
                $borrowerGroup->save();
            }

            $borrowerGroup = BorrowerGroup::where('title', $customer->company)->first();

            if ($borrowerGroup) {
                $borrower->borrowerGroups()->attach($borrowerGroup->id);
                $borrower->save();
            }
        }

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
        })
            ->orderByRaw('LENGTH(borrower_no)')
            ->paginate();

        $this->workingStatuses = WorkingStatus::getValues();

        return view('livewire.borrowers.index', compact('borrowers'));
    }
}
