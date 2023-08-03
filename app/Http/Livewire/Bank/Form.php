<?php

namespace App\Http\Livewire\Bank;

use App\Enums\BankType;
use App\Models\Bank;
use App\Models\Customer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public Bank $bank;
    public $customer_id;
    public $customerName;
    public $coaName;

    public function rules()
    {
        return [
            'customer_id' => ['bail', 'nullable'],
            'bank.name' => ['bail', 'required'],
            'bank.chart_of_account_id' => ['bail', 'nullable', 'exists:chart_of_accounts,id'],
            'bank.address' => ['bail', 'required'],
            'bank.account_number' => ['bail', 'nullable'],
            'bank.card_number' => ['bail', 'required'],
            'bank.account_type' => ['bail', 'required'],
            'bank.pin_number' => ['bail', 'nullable'],
        ];
    }

    public function mount($bankId = null)
    {
        $this->bank = Bank::findOrNew($bankId);
        $this->dispatchBrowserEvent('load-borrowers');
        
        if ($bankId) {
            $this->customer_id = $this->bank->borrower->customer_id ?? null;
            $customer = Customer::find($this->customer_id);
            $this->customerName = object_get($customer, 'name');
            if ($this->bank->chart_of_account_id) {
                $this->coaName = $this->bank->chartOfAccount->name;
            }
        }
    }

    public function saveBank()
    {
        $this->validate();

        $statusMessage = 'Bank has been created.';
        if ($this->bank->id) {
            $statusMessage = 'Bank has been updated.';
        }

        $customer = Customer::find($this->customer_id);
        $this->bank->borrower_id = $customer->borrower->id ?? null;
        $this->bank->save();

        $this->closeModal();
        $this->emitTo('bank.index', 'refreshBank');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        $bankTypes = BankType::getValues();

        return view('livewire.bank.form', compact('bankTypes'));
    }
}
