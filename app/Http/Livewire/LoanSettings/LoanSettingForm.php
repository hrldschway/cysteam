<?php

namespace App\Http\Livewire\LoanSettings;

use App\Enums\LoanState;
use App\Models\Loan;
use App\Models\LoanSetting;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanSettingForm extends Component
{
    use LivewireAlert;

    public $loanId, $loanSettingId;
    public $loanSetting;
    public $settingLoanState;
    public $loan;
    public $is_automated_penalty, $penalty_percentage;
    public $vatPercentage, $interestRate;

    protected function rules()
    {
        return [
            'loanSetting.is_automated_penalty' => ['bail', 'boolean'],
            'loanSetting.penalty_percentage' => ['bail', 'numeric', 'min:0.01'],
            'loan.vat_percentage' => ['bail', 'nullable'],
            'loan.interest_rate' => ['bail', 'nullable'],
        ];
    }

    public function mount($loanId, $loanSettingId = null)
    {
        $this->loanId = $loanId;
        $this->loan = Loan::find($this->loanId);
        $this->settingLoanState = $this->loan->state;
        $this->loanSetting = LoanSetting::findOrNew($loanSettingId);

        if ($this->loan->vat_percentage) {
            $decimalValue = $this->loan->vat_percentage;
            $percentageValue = $decimalValue * 100;
            $this->vatPercentage = number_format($percentageValue) . '%';
        }

        if ($this->loan->interest_rate) {
            $decimalValue = $this->loan->interest_rate;
            $this->interestRate = number_format($decimalValue) . '%';
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = 'Loan settings updated.';

        $this->loanSetting->loan_id = $this->loanId;
        $this->loanSetting->save();

        $this->loan->state = $this->settingLoanState;
        $this->loan->vat_percentage = isset($this->loan->vat_percentage) ? 
            $this->loan->vat_percentage : null;
        $this->loan->interest_rate = isset($this->loan->interest_rate) ? 
            $this->loan->interest_rate : null;
        $this->loan->save();

        $this->emitTo('loans.loan-details', 'refreshLoan');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $loanStates = [LoanState::OPEN, LoanState::DEFAULT];

        return view('livewire.loan-settings.loan-setting-form', compact('loanStates'));
    }
}
