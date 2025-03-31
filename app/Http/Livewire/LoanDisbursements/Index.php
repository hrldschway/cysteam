<?php

namespace App\Http\Livewire\LoanDisbursements;

use App\Enums\LoanDeductionType;
use App\Enums\LoanState;
use App\Models\BorrowerApplication;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Services\Lending\LoanFundService;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveBorrowerApplicationReleaseDate'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openReleaseDate(int $borrowerApplicationId)
	{
		$borrowerApplication = BorrowerApplication::select('id', 'received_date', 'released_date')
			->where('id', $borrowerApplicationId)->first();
		$this->dispatchBrowserEvent('release-date-input-field', compact('borrowerApplication'));
	}

    public function saveBorrowerApplicationReleaseDate(int $borrowerApplicationId, $releasedDate)
	{
		if ($borrowerApplication = BorrowerApplication::find($borrowerApplicationId)) {
			$editMode = $borrowerApplication->released_date ? true : false;
			$borrowerApplication->released_date = Carbon::parse($releasedDate)->format('Y-m-d');
			$borrowerApplication->save();

			$borrower = $borrowerApplication->loan->borrower;

			if ($loan = $borrowerApplication->loan) {
				$loansCount = $borrower->loans()->count();
				$loanNo = 'LN' . str_pad($loansCount, 2, '0', STR_PAD_LEFT);
				$loan->loan_number = $loanNo . $borrower->borrower_no;
				$loan->state = LoanState::OPEN;
				$loan->save();
			}

            $loanDeductions = $loan->loanDeductions;
            foreach ($loanDeductions as $loanDeduction) {
                if ($loanDeduction->loan_deduction_type == LoanDeductionType::SAVINGS) {
                    // to do: Savings Account
                } else {
                    $payment = new Payment();
                    $payment->user_id = auth()->id();
                    $payment->customer_id = $borrower->customer_id;
                    $payment->amount = $loanDeduction->amount;
                    $payment->amount_to_words = convertNumberToWords($loanDeduction->amount);
                    $payment->payment_amount_type = $loanDeduction->loan_deduction_type;
                    $payment->receipt_number = $loanDeduction->id;
                    $payment->date = $borrowerApplication->released_date;
                    $payment->save();

                    $collectionTransaction = new CollectionTransaction();
                    $collectionTransaction->borrower_id = $borrower->id;
                    $collectionTransaction->loan_id = $loan->id;
                    $collectionTransaction->source_id = $payment->id;
                    $collectionTransaction->source_type = get_class($payment);
                    $collectionTransaction->reference_id = $borrowerApplication->id;
                    $collectionTransaction->amount = $loanDeduction->amount;
                    $collectionTransaction->type = 'add';
                    $collectionTransaction->balance = 0;
                    $collectionTransaction->payment_type = $loanDeduction->loan_deduction_type;
                    $collectionTransaction->due_date_at = $borrowerApplication->released_date;
                    $collectionTransaction->save();
                }
            }
            
            $loanFundService = app(LoanFundService::class);
            $loanFundService->disburseLoan($loan, "Disbursement of Loan {$borrowerApplication->approved_amount}");

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The loan was successfully released.',
            ]);
		}
	}

    public function render()
    {
        $borrowerApplications = BorrowerApplication::where('state', LoanState::APPROVED)
            ->whereNotNull('approved_amount')
            ->whereNull('released_date')
            ->paginate();

        return view('livewire.loan-disbursements.index', 
            compact(
                'borrowerApplications'
            )
        );
    }
}
