<?php

namespace App\Http\Livewire\LoanDisbursements;

use App\Enums\LoanDeductionType;
use App\Models\BorrowerApplication;
use App\Models\SavingsAccounts;
use Carbon\Carbon;
use Livewire\Component;

class DisbursementModal extends Component
{
    public $showModal = false;
    public $borrowerApplicationId;
    public $borrowerApplication;
    public $loanDetails = [];
    public $deductions = [];
    public $savingsDeductions = [];
    public $totalDeductions = 0;
    public $totalSavings = 0;
    public $netProceeds = 0;
    public $releaseDate;
    public $minDate;
    public $maxDate;
    public $availableSavingsAccounts = [];
    public $selectedSavingsAccounts = [];
    public $hasAmortizationSchedule = false;

    protected $listeners = [
        'openDisbursementModal' => 'openModal',
    ];

    public function openModal($borrowerApplicationId)
    {
        $this->borrowerApplicationId = $borrowerApplicationId;
        $this->loadApplicationData();
        $this->showModal = true;
    }

    public function loadApplicationData()
    {
        $borrowerApplication = BorrowerApplication::with([
            'loan',
            'loan.borrower',
            'loan.borrower.customer.savingsAccounts.accountType',
            'loan.loanDeductions' => function($query) {
                $query->orderBy('loan_deduction_type');
            },
            'loan.amortizationSchedules'
        ])->find($this->borrowerApplicationId);

        if (!$borrowerApplication) {
            return;
        }

        $this->borrowerApplication = $borrowerApplication;

        // Check if loan has amortization schedules
        $this->hasAmortizationSchedule = $borrowerApplication->loan->amortizationSchedules && 
                                        $borrowerApplication->loan->amortizationSchedules->count() > 0;

        // Set loan details
        $this->loanDetails = [
            'borrower_name' => $borrowerApplication->loan->borrower->name,
            'loan_number' => $borrowerApplication->loan->loan_number ?? 'LN' . $borrowerApplication->loan->borrower->borrower_no,
            'approved_amount' => $borrowerApplication->approved_amount ?? 0,
        ];

        // Get available savings accounts directly from customer relationship
        $customer = $borrowerApplication->loan->borrower->customer;
        $this->availableSavingsAccounts = [];
        
        if ($customer && $customer->savingsAccounts) {
            $this->availableSavingsAccounts = $customer->savingsAccounts
                ->where('status', 'active')
                ->values()
                ->map(function($account) {
                    return [
                        'id' => $account->id,
                        'account_number' => $account->account_number,
                        'account_type' => $account->accountType ? $account->accountType->name : 'Unknown',
                        'current_balance' => $account->current_balance,
                        'label' => "{$account->account_number} (" . ($account->accountType ? $account->accountType->name : 'Unknown') . ") - " . money($account->current_balance, 'PHP')
                    ];
                })->toArray();
        }

        // Process deductions
        $this->deductions = [];
        $this->savingsDeductions = [];
        $this->totalDeductions = 0;
        $this->totalSavings = 0;
        $this->selectedSavingsAccounts = [];

        foreach ($borrowerApplication->loan->loanDeductions as $deduction) {
            if ($deduction->loan_deduction_type == LoanDeductionType::SAVINGS_ACCOUNT) {
                $deductionId = $deduction->id;
                $this->savingsDeductions[] = [
                    'id' => $deductionId,
                    'type' => $deduction->loan_deduction_type,
                    'amount' => $deduction->amount,
                ];
                
                // Default to first savings account if available
                if (!empty($this->availableSavingsAccounts)) {
                    $this->selectedSavingsAccounts[$deductionId] = $this->availableSavingsAccounts[0]['id'];
                }
                
                $this->totalSavings += $deduction->amount;
            } else {
                $this->deductions[] = [
                    'id' => $deduction->id,
                    'type' => $deduction->loan_deduction_type,
                    'name' => $deduction->name,
                    'amount' => $deduction->amount,
                ];
                $this->totalDeductions += $deduction->amount;
            }
        }

        // Calculate net proceeds
        $grandTotal = $this->totalDeductions + $this->totalSavings;
        $this->netProceeds = $this->loanDetails['approved_amount'] - $grandTotal;

        // Set release date constraints
        $today = Carbon::today()->format('Y-m-d');
        $this->minDate = $today;
        $this->maxDate = $borrowerApplication->received_date ?? $today;
        $this->releaseDate = $today;
    }

    public function releaseLoan()
    {
        $this->validate([
            'releaseDate' => 'required|date|date_format:Y-m-d',
        ]);

        // Validate that all savings deductions have an associated account
        if (count($this->savingsDeductions) > 0) {
            foreach ($this->savingsDeductions as $deduction) {
                if (!isset($this->selectedSavingsAccounts[$deduction['id']])) {
                    $this->addError('savings_account', 'Please select a savings account for all deductions.');
                    return;
                }
            }
        }

        $this->emitUp('saveBorrowerApplicationReleaseDate', 
            $this->borrowerApplicationId, 
            $this->releaseDate, 
            $this->selectedSavingsAccounts
        );
        
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset([
            'borrowerApplicationId',
            'loanDetails',
            'deductions',
            'savingsDeductions',
            'totalDeductions',
            'totalSavings',
            'netProceeds',
            'releaseDate',
            'availableSavingsAccounts',
            'selectedSavingsAccounts'
        ]);
    }

    public function render()
    {
        return view('livewire.loan-disbursements.disbursement-modal');
    }
}
