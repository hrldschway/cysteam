<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\BorrowerPrefixType;
use App\Enums\WorkingStatus;
use App\Models\Borrower;
use App\Models\BorrowerGroup;
use App\Models\Customer;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $borrower;

    public $customer_id, $prefix_type = BorrowerPrefixType::LRP;

    public $selectedCustomer;

    protected function rules()
    {
        return [
            'customer_id' => ['bail', 'required', function ($attribute, $value, $fail) {
                if ($this->checkIfExistsInPivotTable($value)) {
                    $fail('The customer already has a borrower profile.');
                }
            }],
            'prefix_type' => ['bail', 'required', new EnumValue(BorrowerPrefixType::class)],
            'borrower.working_status' => ['bail', 'required', new EnumValue(WorkingStatus::class)],
            'borrower.description' => ['bail', 'nullable']
        ];
    }

    public function mount($borrowerId = null)
    {
        $this->borrower = Borrower::findOrNew($borrowerId);
        
        if ($borrowerId) {
            $this->customer_id = $this->borrower->customer_id;
            $customer = Customer::find($this->borrower->customer_id);
            $this->selectedCustomer = object_get($customer, 'name');
            $this->borrower->borrower_no = $this->borrower->borrower_no;
        }
    }

    public function checkIfExistsInPivotTable($customerId)
    {
        return Borrower::where('customer_id', $customerId)->exists();
    }

    public function updatedCustomerId($value)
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

    public function saveBorrower()
    {
        if (!$this->borrower->id) {
            $this->validate();
        }

        $statusMessage = 'Borrower has been created.';
        if ($this->borrower->id) {
            $statusMessage = 'Borrower has been updated.';
        }
        
        $this->borrower->customer_id = $this->customer_id;
        $this->borrower->save();
        
        if (!$this->borrower->borrower_no) {
            $prefix = $this->prefix_type == BorrowerPrefixType::LRP ? 'LRP' : 'LRPM';
            $this->borrower->borrower_no = $prefix . str_pad($this->borrower->id, 6, '0', STR_PAD_LEFT);
            $this->borrower->save();
        }

        $customer = Customer::find($this->borrower->customer_id);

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
                $this->borrower->borrowerGroups()->attach($borrowerGroup->id);
                $this->borrower->save();
            }
        }

        $this->closeModal();
        $this->emitTo('borrowers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $workingStatuses = WorkingStatus::getValues();
        $borrowerPrefixTypes = BorrowerPrefixType::getValues();

        return view('livewire.borrowers.form', compact('workingStatuses', 'borrowerPrefixTypes'));
    }
}
