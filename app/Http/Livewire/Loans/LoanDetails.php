<?php

namespace App\Http\Livewire\Loans;

use App\Enums\BorrowerApplicationState;
use App\Models\BorrowerApplication;
use App\Models\Comment;
use App\Models\Loan;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanDetails extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'loanTabDisplay' => ['except' => 'statistics']
    ];

    public $loanId, $loanApplicationId;

    public $loanTabDisplay = 'statistics';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'refreshLoan' => '$refresh',
            'deleteLoan',
            'saveLoan'
        ];
    }

    public function changeTabDisplay($tabDisplay)
    {
        if ($tabDisplay == 'statistics') {
            $this->dispatchBrowserEvent('render-chart');
        }
        $this->loanTabDisplay = $tabDisplay;
    }

    protected function getLoan(): ?Loan
    {
        return Loan::find($this->loanId);
    }

    protected function getLoanApplication(): ?BorrowerApplication
    {
        return BorrowerApplication::find($this->loanApplicationId);
    }

    public function editLoan()
    {
        $this->alert('warning', 'Enter Loan Amount', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'saveLoan',
            'input' => 'text',
            'inputValue' => object_get($this->getLoan(), 'amount', null),
            'inputValidator' => '(value) => new Promise((resolve) => ' .
                '  resolve(' .
                '    /^[+]?([.]\d+|\d+[.]?\d*)$/.test(value) ?' .
                '    undefined : "Enter a valid amount."' .
                '  )' .
                ')',
            'allowOutsideClick' => false,
            'timer' => null
        ]);
    }

    public function saveLoan($data)
    {
        $loan = $this->getLoan();
        $loan->amount = Arr::get($data, 'value');
        $loan->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Loan has been updated.',
        ]);
    }

    public function confirmDeleteLoan()
    {
        $this->alert('warning', 'Remove Loan', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Deleting the loan will also remove its borrower application. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLoan',
            'showCancelButton' => true,
            'onDismissed' => '',
        ]);
    }

    public function deleteLoan()
    {
        $loan = $this->getLoan();
        $borrowerId = $loan->borrower_id;
        $loan->delete();
        session()->flash('status', 'Loan has been deleted.');
        return redirect()->route('borrowers.show', $borrowerId);
    }

    public function submitLoanApplication()
    {
        if ($loanApplication = BorrowerApplication::where('loan_id', $this->loanId)
            ->where('state', '!=', BorrowerApplicationState::REJECTED)->first()
        ) {
            $this->alert('info', 'Loan already has an existing application.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Redirecting you to application details.',
            ]);
        } else {
            $loan = $this->getLoan();
            $loanApplication = BorrowerApplication::firstOrNew([
                'loan_id' => $this->loanId,
                'requested_amount' => object_get($loan, 'amount'),
            ]);
            if ($loanApplication->state === BorrowerApplicationState::REJECTED) {
                $loanApplication->state = BorrowerApplicationState::FOR_APPROVAL;
            } else {
                $loanApplication->state = BorrowerApplicationState::IN_PROGRESS;
            }
            $loanApplication->save();

            $this->alert('success', 'The application was submitted.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Redirecting you to application details.',
            ]);
            return redirect()->route('borrowers.loanApplicationDetails', [$loan->id, $loanApplication->id]);
        }
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
        $this->loanApplicationId = BorrowerApplication::select('id')
            ->where('loan_id', $this->loanId)->pluck('id')->first();
    }

    public function render()
    {
        $loan = $this->getLoan();
        $loanApplication = $this->getLoanApplication();
        $commentsCount = Comment::where('commentable_type', Loan::class)
            ->where('commentable_id', $loan->id)->count();
            
        // Check if we need to show amortization warning
        $showAmortizationWarning = false;
        if ($loanApplication && 
            $loanApplication->state == BorrowerApplicationState::APPROVED && 
            !$loan->confirmed_amortization) {
            $showAmortizationWarning = true;
        }

        return view('livewire.loans.loan-details', compact('loan', 'loanApplication', 'commentsCount', 'showAmortizationWarning'));
    }
}
