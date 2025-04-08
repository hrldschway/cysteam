<?php

namespace App\Http\Livewire\LoanDisbursements;

use App\Enums\LoanDeductionType;
use App\Enums\LoanState;
use App\Models\BorrowerApplication;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Models\SavingsAccounts;
use App\Models\SavingsTransaction;
use App\Services\Lending\LoanFundService;
use App\Services\SavingsAccounts\SavingsAccountsService;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'filter' => ['except' => '']
    ];

    public $search;
    public $filter = ''; // Track the current filter: '', 'highest', or 'recent'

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

    public function updatedFilter()
    {
        $this->resetPage();
    }

    public function setFilter($filterValue)
    {
        $this->filter = $filterValue;
        $this->resetPage();
    }

    public function saveBorrowerApplicationReleaseDate(int $borrowerApplicationId, $releasedDate, $selectedSavingsAccounts = [])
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

			$loanFundService = app(LoanFundService::class);
            $loanFundService->disburseLoan($loan, "Disbursement of Loan {$borrowerApplication->approved_amount}");

            // Get the SavingsAccountsService instance
            $savingsAccountsService = app(SavingsAccountsService::class);

            $loanDeductions = $loan->loanDeductions;
            foreach ($loanDeductions as $loanDeduction) {
                if ($loanDeduction->loan_deduction_type == LoanDeductionType::SAVINGS_ACCOUNT) {
                    // Process savings account deposits using the service
                    if (isset($selectedSavingsAccounts[$loanDeduction->id])) {
                        $savingsAccountId = $selectedSavingsAccounts[$loanDeduction->id];
                        
                        try {
                            // Use the service's deposit method to ensure proper transaction handling
                            $savingsAccountsService->deposit([
                                'savings_accounts_id' => $savingsAccountId,
                                'amount' => $loanDeduction->amount,
                                'description' => "Loan Deduction - Savings from Loan {$loan->loan_number}",
                                'reference_number' => $loan->loan_number,
                                'user_id' => auth()->id(),
                                'transaction_date' => Carbon::parse($borrowerApplication->released_date),
                                'source' => 'loan_deduction',
                                'source_id' => $loanDeduction->id
                            ]);
                        } catch (\Exception $e) {
                            // Optionally alert the user about the issue
                            $this->alert('warning', '', [
                                'position' => 'center',
                                'timer' => 5000,
                                'toast' => false,
                                'text' => "Failed to deposit to savings account: {$e->getMessage()}",
                            ]);
                        }
                    }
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

		
					 // Record the repayment in loan fund transactions
					 $loanFundService->collectRepayment(
						 $loan,
						 $collectionTransaction,
						 $loanDeduction->amount,
						 "Deduction collection from Loan #{$loan->loan_number}"
					 );
                }
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The loan was successfully released.',
            ]);
            
            // Add this line to refresh the list without full page reload
            $this->emit('refresh');
        }
    }

    public function render()
    {
        $query = BorrowerApplication::where('state', LoanState::APPROVED)
            ->whereHas('loan', function ($query) {
                $query->where('state', '!=', LoanState::CANCELLED);
            })
            ->whereNotNull('approved_amount')
            ->whereNull('released_date');
            
        // Fixed search functionality to access customer name correctly
        if ($this->search) {
            $query->whereHas('loan', function($loanQuery) {
                $loanQuery->whereHas('borrower.customer', function($customerQuery) {
                    $customerQuery->where('name', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('borrower', function($borrowerQuery) {
                    $borrowerQuery->where('borrower_no', 'like', '%' . $this->search . '%');
                });
            });
        }
        
        // Apply sorting based on filter
        switch ($this->filter) {
            case 'highest':
                $query->orderBy('approved_amount', 'desc');
                break;
                
            case 'recent':
                $query->orderBy('created_at', 'desc');
                break;
                
            default:
                // Default sort by application date (newest first)
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $borrowerApplications = $query->paginate(10);

        return view('livewire.loan-disbursements.index', 
            compact(
                'borrowerApplications'
            )
        );
    }
}
