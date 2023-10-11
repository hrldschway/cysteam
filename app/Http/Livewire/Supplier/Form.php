<?php

namespace App\Http\Livewire\Supplier;

use App\Enums\ModeOfPayment;
use App\Enums\PaymentTerms;
use App\Enums\VatType;
use App\Models\Supplier;
use BenSampo\Enum\Rules\EnumValue;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $supplier;
    public $chartOfAccountName;
    public $isChildless = false;

    protected function rules()
    {
        return [
            'supplier.name' => ['bail', 'required'],
            'supplier.chart_of_account_id' => ['bail', 'nullable'],
            'supplier.email' => ['bail', 'nullable'],
            'supplier.address' => ['bail', 'nullable'],
            'supplier.contacts' => ['bail', 'nullable', 'digits_between:11,13'],
            'supplier.tin' => ['bail', 'nullable'],
            'supplier.mode_of_payment' => ['bail', 'required', new EnumValue(ModeOfPayment::class)],
            'supplier.terms' => ['bail', 'required', new EnumValue(PaymentTerms::class)],
            'supplier.is_principal' => ['bail', 'boolean'],
            'supplier.withholding_tax' => ['bail', 'numeric'],
            'supplier.vat_type' => ['bail', 'nullable', new EnumValue(VatType::class)],
            'supplier.is_vatable' => ['bail', 'boolean']
        ];
    }

    public function mount($supplierId = null)
    {
        $this->supplier = Supplier::findOrNew($supplierId);
        
        if (!$this->supplier->id) {
            $this->supplier->is_vatable = 0;
            $this->supplier->is_principal = 0;
        }

        if ($this->supplier->id && $this->supplier->chartOfAccount) {
            if ($this->supplier->chartOfAccount->children->count() == 0) {
                $this->isChildless = true;
                $this->chartOfAccountName = $this->supplier->chartOfAccount->name;
            }
        }
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function save()
    {
        $this->validate();

        $statusMessage = 'Supplier has been created.';
        if ($this->supplier->id) {
            $statusMessage = 'Supplier has been updated.';
        }

        $this->supplier->name = $this->supplier->name;
        $this->supplier->chart_of_account_id = $this->supplier->chart_of_account_id;
        $this->supplier->email = $this->supplier->email;
        $this->supplier->address = $this->supplier->address;
        $this->supplier->contacts = $this->supplier->contacts;
        $this->supplier->tin = $this->supplier->tin;
        $this->supplier->mode_of_payment = $this->supplier->mode_of_payment;
        $this->supplier->terms = $this->supplier->terms;
        $this->supplier->is_principal = $this->supplier->is_principal;
        $this->supplier->withholding_tax = $this->supplier->withholding_tax;
        $this->supplier->vat_type = $this->supplier->vat_type;
        $this->supplier->is_vatable = $this->supplier->is_vatable;
        $this->supplier->save();

        $this->closeModal();
        $this->emitTo('supplier.index', 'refresh');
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
        $vatTypes = VatType::getValues();

        return view('livewire.supplier.form', 
            compact('modeOfPayments', 'paymentTerms', 'vatTypes')
        );
    }
}
