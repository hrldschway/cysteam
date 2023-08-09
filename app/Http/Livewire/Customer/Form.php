<?php

namespace App\Http\Livewire\Customer;

use App\Enums\ModeOfPayment;
use App\Enums\PaymentTerms;
use App\Models\Customer;
use App\Models\Municipality;
use BenSampo\Enum\Rules\EnumValue;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer;
    public $barangays;
    public $customerCategoryName;
    public $municipalityName;
    public $barangayName;
    public $isKeyAccount = false;
    public $oldBirthday;

    protected function rules()
    {
        $commonRules = [
            'customer.barangay_id' => ['bail', 'nullable', 'exists:barangays,id'],
            'customer.customer_category_id' => ['bail', 'nullable', 'exists:customer_categories,id'],
            'customer.municipality_id' => ['bail', 'nullable', 'exists:municipalities,id'],
            'customer.contact_number' => ['bail', 'nullable', 'digits_between:11,13'],
            'customer.credit_limit' => ['bail', 'nullable', 'numeric'],
            'customer.details' => ['bail', 'nullable'],
            'customer.email' => ['bail', 'email', 'nullable'],
            'customer.date_of_birth' => ['date', 'nullable'],
            'customer.extension_name' => ['bail', 'nullable'],
            'customer.mode_of_payment' => ['bail', 'required', new EnumValue(ModeOfPayment::class)],
            'customer.street' => ['bail', 'nullable'],
            'customer.tin' => ['bail', 'nullable'],
            'customer.payment_terms' => ['bail', 'required', new EnumValue(PaymentTerms::class)],
        ];

        switch (1) {
            case env('LENDING'):
                $specificRules = [
                    'customer.first_name' => ['bail', 'required'],
                    'customer.middle_name' => ['bail', 'nullable'],
                    'customer.last_name' => ['bail', 'required'],
                    'customer.company' => ['bail', 'nullable'],
                    'customer.personnel_name' => ['bail', 'nullable'],
                    'customer.date_of_birth' => ['date', 'nullable'],
                    'customer.mode_of_payment' => ['bail', 'required'],
                    'customer.tin' => ['bail', 'nullable'],
                ];
                break;

            case env('RETAIL'):
                $specificRules = [
                    'customer.name' => ['bail', 'required'],
                    'customer.company' => ['bail', 'required'],
                    'customer.first_name' => ['bail', 'nullable'],
                    'customer.middle_name' => ['bail', 'nullable'],
                    'customer.last_name' => ['bail', 'nullable'],
                    'customer.personnel_name' => ['bail', 'nullable'],
                    'customer.date_of_birth' => ['date', 'nullable'],
                    'customer.mode_of_payment' => ['bail', 'required'],
                    'customer.tin' => ['bail', 'nullable'],
                ];
                break;

            default:
                $specificRules = [
                    'customer.company' => ['bail', 'required'],
                    'customer.personnel_name' => ['bail', 'required'],
                ];
                break;
        }

        return array_merge($commonRules, $specificRules);
    }

    public function mount($customerId = null)
    {
        $this->customer = Customer::findOrNew($customerId);

        if ($this->customer->id) {
            $this->customerCategoryName = $this->customer->customerCategory->category ?? null;
            $this->barangayName = $this->customer->barangay->name ?? null;
            $this->municipalityName = $this->customer->municipality->name ?? null;
            $this->oldBirthday = !is_null($this->customer->date_of_birth) ? Carbon::parse($this->customer->date_of_birth)->format('F j, Y') : null;
            $this->isKeyAccount = $this->customer->is_key_account;

            if ($this->customer->municipality_id) {
                $municipality = $this->customer->municipality;
                $this->barangays = $municipality->barangays()->orderBy('name')->get();
            }
        }
    } 
    
    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function updatedCustomerMunicipalityId($value)
    {
        $municipality = Municipality::find($value);

        $this->barangays = $municipality->barangays()->orderBy('name')->get();
        $this->dispatchBrowserEvent('render-barangay-select');
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->customer->id ?
        'The customer was successfully updated.' :
        'The customer was successfully created.';
        
        $this->customer->first_name = $this->customer->first_name ?? null;
        $this->customer->middle_name = $this->customer->middle_name ?? null;
        $this->customer->last_name = $this->customer->last_name ?? null;
        $this->customer->personnel_name = $this->customer->personnel_name ?? null;
        $this->customer->company = $this->customer->company ?? null;
        $this->customer->extension_name = $this->customer->extension_name ?? null;
        $this->customer->customer_category_id = $this->customer->customer_category_id ?? null;
        $this->customer->details = $this->customer->details ?? null;
        $this->customer->street = $this->customer->street ?? null;
        $this->customer->municipality_id = $this->customer->municipality_id ?? null;
        $this->customer->barangay_id = $this->customer->barangay_id ?? null;
        $this->customer->contact_number = $this->customer->contact_number ?? null;
        $this->customer->email = $this->customer->email ?? null;
        $this->customer->date_of_birth = isset($this->customer->date_of_birth) ? Carbon::parse($this->customer->date_of_birth)->format('Y-m-d') : null;
        $this->customer->mode_of_payment = $this->customer->mode_of_payment ?? null;
        $this->customer->payment_terms = $this->customer->payment_terms ?? null;
        $this->customer->credit_limit = $this->customer->credit_limit ?? null;
        $this->customer->is_key_account = $this->isKeyAccount == true ? true : false;

        if (env('LENDING')) {
            $middleName = $this->customer->middle_name ? $this->customer->middle_name . ' ' : '';
            $fullName = $this->customer->first_name . ' ' . $middleName . $this->customer->last_name;
            $this->customer->name = $fullName;
        } else {
            if (!env('RETAIL')) {
                $extensionName = $this->customer->extension_name ? ' ' . '(' . $this->customer->extension_name . ')' : '';
                $this->customer->name = $this->customer->company . $extensionName;
            }
        }
        
        $this->customer->save();

        $this->closeModal();
        $this->emitTo('customer.index', 'refresh');
        $this->emitTo('customer.customer-details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $modeOfPayments = ModeOfPayment::getValues();
        $paymentTerms = PaymentTerms::getValues();

        return view('livewire.customer.form', 
            compact(
                'modeOfPayments',
                'paymentTerms'
            ));
    }
}
