<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\WorkingStatus;
use App\Models\Barangay;
use App\Models\Borrower;
use App\Models\BorrowerGroup;
use App\Models\Customer;
use App\Models\Municipality;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $borrower;
    public $customer;
    public $municipalityName, $barangayName;

    protected function rules()
    {
        return [
            'customer.first_name' => ['bail', 'required'],
            'customer.middle_name' => ['bail', 'nullable'],
            'customer.last_name' => ['bail', 'required'],
            'customer.company' => ['bail', 'nullable'],
            'customer.barangay_id' => ['bail', 'nullable', 'exists:barangays,id'],
            'customer.municipality_id' => ['bail', 'nullable', 'exists:municipalities,id'],
            'customer.contact_number' => ['bail', 'nullable', 'digits_between:11,13'],
            'customer.email' => ['bail', 'email', 'nullable'],
            'customer.street' => ['bail', 'nullable'],
            'borrower.borrower_prefix' => ['bail', 'required'],
            'borrower.working_status' => ['bail', 'required', new EnumValue(WorkingStatus::class)],
            'borrower.description' => ['bail', 'nullable']
        ];
    }

    public static function modalMaxWidth(): string
    {
        return '3xl';
    }

    public function mount($borrowerId = null, $customerId = null)
    {
        $this->borrower = Borrower::findOrNew($borrowerId);
        $this->customer = Customer::findOrNew($customerId);
        
        if ($borrowerId) {
            $this->borrower->borrower_no = $this->borrower->borrower_no;

            if ($municipality = Municipality::find($this->customer->municipality_id)) {
                $this->municipalityName = $municipality->name;

                if ($barangay = Barangay::find($this->customer->barangay_id)) {
                    $this->barangayName = $barangay->name;
                }
            }
        }
    }

    public function updatedCustomerMunicipalityId($value)
    {
        $municipality = Municipality::find($value);
        $this->dispatchBrowserEvent('render-barangay-select', $municipality->id);
    }

    public function saveBorrower()
    {
        try {
            DB::beginTransaction();
            $this->validate();

            $statusMessage = 'Borrower has been created.';
            if ($this->borrower->id) {
                $statusMessage = 'Borrower has been updated.';
            }
    
            $middleName = $this->customer->middle_name ? $this->customer->middle_name . ' ' : '';
            $fullName = $this->customer->first_name . ' ' . $middleName . $this->customer->last_name;

            $this->customer->name = $fullName;
            $this->customer->save();
            
            $this->borrower->customer_id = $this->customer->id;
            $this->borrower->borrower_prefix = $this->borrower->borrower_prefix;
            $this->borrower->save();
    
            if ($this->customer->company) {
                $companyExists = DB::table('borrower_groups')
                    ->where('title', $this->customer->company)
                    ->exists();
    
                if (!$companyExists) {
                    $borrowerGroup = new BorrowerGroup();
                    $borrowerGroup->title = $this->customer->company;
                    $borrowerGroup->save();
                }
    
                $borrowerGroup = BorrowerGroup::where('title', $this->customer->company)->first();
    
                if ($borrowerGroup) {
                    $this->borrower->borrowerGroups()->attach($borrowerGroup->id);
                    $this->borrower->save();
                }
            }
            
            DB::commit();
            $this->closeModal();
            $this->emitTo('borrowers.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $statusMessage,
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }
    }

    public function render()
    {
        $workingStatuses = WorkingStatus::getValues();
        $borrowerPrefixTypes = [env('BORROWER_PREFIX_1'), env('BORROWER_PREFIX_2')];

        return view('livewire.borrowers.form', 
            compact(
                'workingStatuses', 
                'borrowerPrefixTypes'
            )
        );
    }
}
