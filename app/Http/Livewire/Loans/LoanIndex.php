<?php

namespace App\Http\Livewire\Loans;

use App\Enums\LoanState;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\Collateral;
use App\Models\CollectionTransaction;
use App\Models\File;
use App\Models\Loan;
use App\Models\LoanDeduction;
use App\Models\LoanFile;
use App\Models\LoanGuarantor;
use App\Models\LoanPenalty;
use App\Models\LoanPromissoryNote;
use App\Models\LoanSetting;
use App\Models\ReceiptLoanBalance;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanIndex extends Component
{
    use LivewireAlert;

    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $pageName = 'loanPage';
    
    public $borrowerId;
    public $search;
    public $selectedState = 'All';

    protected function getLoans()
    {
        $loans = Loan::where('borrower_id', $this->borrowerId)->where('state', '!=', LoanState::REJECTED)
            ->where('state', '!=', LoanState::CANCELLED);

        if (in_array($this->selectedState, LoanState::getValues())) {
            $loans = $loans->where('state', $this->selectedState);
        }

        return $loans->latest()->paginate(5);
    }

    protected function getListeners()
    {
        return [
            'deleteLoan',
            'saveLoan'
        ];
    }

    public function createLoan()
    {
        $this->alert('warning', 'Enter Loan Amount', [
            'icon' => false,
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'saveLoan',
            'input' => 'text',
            'reverseButtons' => true,
            'inputLabel' => 'Amount',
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

    public function editLoan($loanId)
    {
        $this->alert('warning', 'Enter Loan Amount', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'saveLoan',
            'input' => 'text',
            'inputLabel' => 'Amount',
            'inputValue' => object_get(Loan::find($loanId), 'amount'),
            'inputValidator' => '(value) => new Promise((resolve) => ' .
                '  resolve(' .
                '    /^[+]?([.]\d+|\d+[.]?\d*)$/.test(value) ?' .
                '    undefined : "Enter a valid amount."' .
                '  )' .
                ')',
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['loanId' => $loanId],
        ]);
    }

    public function saveLoan($data)
    {
        $loan = Loan::firstOrNew([
            'id' => Arr::get($data, 'data.loanId')
        ]);

        $messageStatus = 'Loan has been created.';
        if ($loan->id) {
            $messageStatus = 'Loan has been updated.';
        }

        $loan->fill([
            'borrower_id' => $this->borrowerId,
            'amount' => Arr::get($data, 'value')
        ]);
        $loan->balance = $loan->amount;
        $loan->disclosure_received_by = $loan->borrower->name;
        $loan->save();

        $loanSetting = new LoanSetting();
        $loanSetting->loan_id = $loan->id;
        $loanSetting->is_automated_penalty = 1;
        $loanSetting->penalty_percentage = 1;
        $loanSetting->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $messageStatus,
        ]);
    }

    public function confirmDeleteLoan(Loan $loan)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Remove Loan?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLoan',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['loan' => $loan->id]
        ]);
    }

    public function deleteLoan($data)
    {
        $loan = Loan::find(Arr::get($data, 'data.loan'));
        if ($loan) {
            if ($hasAmortizationSchedule = AmortizationSchedule::where('loan_id', $loan->id)->exists()) {
                $this->alert('error', 'Cannot Delete Loan', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The loan has amortization schedule.',
                ]);
            } else {
                BorrowerApplication::where('loan_id', $loan->id)->delete();
                CollectionTransaction::where('loan_id', $loan->id)->delete();
                Collateral::where('loan_id', $loan->id)->delete();
                LoanDeduction::where('loan_id', $loan->id)->delete();
                LoanGuarantor::where('loan_id', $loan->id)->delete();
                LoanSetting::where('loan_id', $loan->id)->delete();
                LoanFile::where('loan_id', $loan->id)->delete();
                LoanPenalty::where('loan_id', $loan->id)->delete();
                LoanPromissoryNote::where('loan_id', $loan->id)->delete();
                ReceiptLoanBalance::where('loan_id', $loan->id)->delete();
                $loan->files()->delete();
                $loan->delete();
                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'Loan has been deleted.',
                ]);
            }
        }
    }

    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;
    }

    public function render()
    {
        $loans = $this->getLoans();

        $borrower = Borrower::find($this->borrowerId);

        $todayDueDates = $borrower->collectionTransactions()
            ->whereHas('loan', function ($query) {
                $query->where('state', '!=', LoanState::CANCELLED);
            })
            ->where('due_date_at', Carbon::now()->format('Y-m-d'))
            ->whereNotNull('due_date_at')->get();

        $thisWeekDueDates = $borrower->collectionTransactions()
            ->whereHas('loan', function ($query) {
                $query->where('state', '!=', LoanState::CANCELLED);
            })
            ->whereBetween('due_date_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->whereMonth('due_date_at', Carbon::now()->month)->whereYear('due_date_at', Carbon::now()->year)
            ->whereNotNull('due_date_at')->orderBy('due_date_at')->get();

        $thisMonthDueDates = $borrower->collectionTransactions()
            ->whereHas('loan', function ($query) {
                $query->where('state', '!=', LoanState::CANCELLED);
            })
            ->whereMonth('due_date_at', Carbon::now()->month)->whereYear('due_date_at', Carbon::now()->year)
            ->whereNotNull('due_date_at')->orderBy('due_date_at')->get();

        return view('livewire.loans.loan-index',
            compact('loans', 'todayDueDates', 'thisWeekDueDates', 'thisMonthDueDates')
        );
    }
}
