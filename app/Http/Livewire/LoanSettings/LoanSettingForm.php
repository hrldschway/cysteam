<?php

namespace App\Http\Livewire\LoanSettings;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Models\CancelTransaction;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\LoanSetting;
use App\Models\Payment;
use App\Traits\Lending\LoanDeleteTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanSettingForm extends Component
{
    use LivewireAlert;
    use LoanDeleteTrait;

    public $loanSettingId;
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

    protected function getListeners()
    {
        return [
            'deleteLoan'
        ];
    }

    public function mount($loanId, $loanSettingId = null)
    {
        $this->loan = Loan::find($loanId);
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

        $this->loanSetting->loan_id = $this->loan->id;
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

    public function cancel(int $loanId)
    {
        $this->dispatchBrowserEvent('cancel-loan', compact('loanId'));
    }

    public function validateCancelLoanPassword(int $loanId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function cancelLoan(int $loan, $attributes = [])
    {
        if ($loan = Loan::find($loan)) {
            $loan->loan_number = $loan->loan_number . ' - CANCELLED';
            $loan->state = LoanState::CANCELLED;
            $loan->save();
            
            $cancelTransaction = new CancelTransaction();
            $cancelTransaction->user_id = auth()->user()->id;
            $cancelTransaction->source_id = $loan->id;
            $cancelTransaction->source_type = get_class($loan);
            $cancelTransaction->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'The loan has been cancelled.',
            ]);

            return redirect()->route('borrowers.show', $this->loan->borrower_id);
        }
    }

    public function restore(int $loanId)
    {
        $this->dispatchBrowserEvent('restore-loan', compact('loanId'));
    }

    public function validateRestoreLoanPassword(int $loanId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function restoreLoan(int $loan, $attributes = [])
    {
        if ($loan = Loan::find($loan)) {
            $loan->loan_number = str_replace(' - CANCELLED', '', $loan->loan_number);
            $loan->state = LoanState::OPEN;
            $loan->save();

            CancelTransaction::where('source_id', $loan->id)
                ->where('source_type', get_class($loan))
                ->delete();
            
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'The loan has been restored.',
            ]);

            return redirect()->route('loans.show', $loan->id);
        }
    }

    public function delete(Loan $loan)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Loan',
            'text' => 'This action is irreversible. Are you absolutely sure you want to proceed?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLoan',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Yes',
            'reverseButtons' => true,
            'data' => ['loan' => $loan->id]
        ]);
    }

    public function deleteLoan($data)
    {
        if ($loan = Loan::find(Arr::get($data, 'data.loan'))) {
            $this->deleteLoanAndAssociatedRecords($loan->id);
        }
    }

    public function render()
    {
        $loanStates = [LoanState::OPEN, LoanState::DEFAULT];

        $hasPayment = CollectionTransaction::
            whereHas('loan', function ($query) {
                $query->where('loan_id', $this->loan->id);
            })->where('source_type', Payment::class)
            ->where('type', CollectionTransactionType::PAYMENT)->exists();

        return view('livewire.loan-settings.loan-setting-form', 
            compact(
                'loanStates',
                'hasPayment'
            )
        );
    }
}
