<?php

namespace App\Http\Livewire\LoanGuarantors;

use App\Models\LoanGuarantor;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class LoanGuarantorForm extends ModalComponent
{
    use LivewireAlert;

    public $loanId, $loanGuarantorId;

    public $loanGuarantor;

    protected function rules()
    {
        return [
            'loanGuarantor.name' => ['required', function ($attr, $value, $fail) {
                $alreadyUsed = LoanGuarantor::where('loan_id', $this->loanId)
                    ->where('id', '!=', object_get($this->loanGuarantor, 'id'))
                    ->where('name', $value)->exists();
                if ($alreadyUsed) {
                    $fail('The guarantor name is already used.');
                }
            }],
            'loanGuarantor.street' => ['required'],
            'loanGuarantor.city' => ['required'],
            'loanGuarantor.province' => ['required'],
            'loanGuarantor.contact_no' => ['required'],
            'loanGuarantor.email' => ['nullable'],
            'loanGuarantor.relationship' => ['required'],
            'loanGuarantor.guarantor_employer' => ['nullable'],
            'loanGuarantor.guarantor_employer_number' => ['nullable'],
            'loanGuarantor.form_of_guarantee' => ['required'],
        ];
    }

    protected function messages()
    {
        return [
            'loanGuarantor.name.required' => 'Provide your name.',
            'loanGuarantor.street.required' => 'Provide your street.',
            'loanGuarantor.city.required' => 'Provide your province.',
            'loanGuarantor.province.required' => 'Provide your province.',
            'loanGuarantor.contact_no.required' => 'Provide your contact number.',
            'loanGuarantor.relationship.required' => 'Provide your relationship to the guarantor.',
            'loanGuarantor.form_of_guarantee.required' => 'Provide your form of guarantee.',
        ];
    }

    public function saveLoanGuarantor()
    {
        $this->validate();
        $statusMessage = 'Guarantor has been created.';
        if ($this->loanGuarantorId) {
            $statusMessage = 'Guarantor has been updated.';
        }
        $this->loanGuarantor->loan_id = $this->loanId;
        $this->loanGuarantor->save();
        $this->closeModal();
        $this->emitTo('loan-guarantors.loan-guarantor-index', 'refreshGuarantorList');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function mount($loanId, $loanGuarantorId = null)
    {
        $this->loanId = $loanId;
        $this->loanGuarantor = LoanGuarantor::findOrNew($loanGuarantorId);
    }

    public function render()
    {
        return view('livewire.loan-guarantors.loan-guarantor-form');
    }
}
