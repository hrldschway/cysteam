<?php

namespace App\Http\Livewire\LoanSettings;

use App\Models\Loan;
use App\Models\LoanSetting;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class LoanSettingForm extends ModalComponent
{
    use LivewireAlert;

    public $loanId, $loanSettingId;

    public $loanSetting;

    public $is_automated_penalty, $penalty_percentage;

    protected function rules()
    {
        return [
            'loanSetting.is_automated_penalty' => ['bail', 'boolean'],
            'loanSetting.penalty_percentage' => ['bail', 'numeric', 'min:1']
        ];
    }

    public function mount($loanId, $loanSettingId = null)
    {
        $this->loanId = $loanId;
        $this->loanSetting = LoanSetting::findOrNew($loanSettingId);
    }

    public function saveSettings()
    {
        $this->validate();
        
        $statusMessage = 'Loan settings updated.';

        $this->loanSetting->loan_id = $this->loanId;
        $this->loanSetting->save();
        
        $this->closeModal();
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
        return view('livewire.loan-settings.loan-setting-form');
    }
}
