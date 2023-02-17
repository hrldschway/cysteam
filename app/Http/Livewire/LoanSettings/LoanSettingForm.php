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

    protected function rules()
    {
        return [
            'loanSetting.is_automated_penalty' => ['bail', 'boolean'],
            'loanSetting.penalty_percentage' => ['bail', 'numeric', 'min:0.01']
        ];
    }

    public function mount($loanId, $loanSettingId = null)
    {
        $this->loanId = $loanId;
        $this->loan = Loan::find($this->loanId);
        $this->settingLoanState = $this->loan->state;
        $this->loanSetting = LoanSetting::findOrNew($loanSettingId);
    }

    public function saveSettings()
    {
        $this->validate();

        $statusMessage = 'Loan settings updated.';

        $this->loanSetting->loan_id = $this->loanId;
        $this->loanSetting->save();

        $this->loan->state = $this->settingLoanState;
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
