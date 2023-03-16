<?php

namespace App\Http\Livewire\Loans;

use App\Enums\BorrowerApplicationState;
use App\Enums\PaymentAmountType;
use App\Models\BorrowerApplication;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Models\Payment;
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
            'deleteLoan',
            'refreshLoan',
            'saveLoan'
        ];
    }

    public function refreshLoan()
    {
        $refresh;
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
            return redirect()->route('borrowers.borrowerApplications');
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
        
        $nextDueDate = $loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->where('balance', '!=', 0)->where('due_date_at', '>=', Date('Y-m-d'))
                ->take(1)->first()->due_date_at ?? null;

        $maturityDate = $loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->max('due_date_at') ?? null;

        $runningBalance = CollectionTransaction::where('loan_id', $this->loanId)
            ->where('source_type', '!=', Payment::class)
                ->where('balance', '>', 0)->sum('balance');

        $loanPenalty = LoanPenalty::where('loan_id', $this->loanId)->sum('amount');

        $principalTotalPaid = CollectionTransaction::where('loan_id', $this->loanId)
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');
        $principalAmount = Loan::where('id', $this->loanId)->sum('amount');

        $principalAmountBalance = $principalAmount - $principalTotalPaid;
        
        $vatTotalPaid = CollectionTransaction::where('loan_id', $this->loanId)
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');
        $vatAmount = Loan::where('id', $this->loanId)->sum('total_vat');

        $vatAmountBalance = $vatAmount - $vatTotalPaid;

        $interestAmountPaid = CollectionTransaction::where('loan_id', $this->loanId)
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
        $interestAmount = Loan::where('id', $this->loanId)->sum('total_interest');

        $interestAmountBalance = $interestAmount - $interestAmountPaid;

        return view('livewire.loans.loan-details', compact('loan', 'loanApplication', 'nextDueDate', 'runningBalance', 'maturityDate', 
            'loanPenalty', 'principalAmountBalance', 'vatAmountBalance', 'interestAmountBalance'));
    }
}
