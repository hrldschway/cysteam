<?php

namespace App\Services\Lending;

use App\Models\Loan;
use App\Models\CollectionTransaction;
use App\Models\LoanFund;
use App\Models\LoanFundTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

class LoanFundService
{
    /**
     * Disburse a loan by deducting the loan's amount from one or more loan funds and logging transactions.
     *
     * @param Loan   $loan         The loan model instance containing loan details.
     * @param string $description  Optional description for each transaction.
     *
     * @return array Returns an array of LoanFundTransaction records.
     *
     * @throws Exception if there are insufficient funds.
     */
    public function disburseLoan(Loan $loan, string $description = 'Loan disbursement'): array
    {
        return DB::transaction(function () use ($loan, $description) {
            $loanAmount = $loan->amount;

            // Retrieve all funds with available balance > 0, sorted by oldest first
            $funds = LoanFund::where('available_amount', '>', 0)
                ->orderBy('created_at')
                ->get();

            // Calculate total available balance across all funds
            $totalAvailable = $funds->sum('available_amount');

            if ($totalAvailable < $loanAmount) {
                throw new Exception('Insufficient funds in all loan funds.');
            }

            $remainingLoanAmount = $loanAmount;
            $transactions = [];

            foreach ($funds as $fund) {
                if ($remainingLoanAmount <= 0) {
                    break;
                }

                // Determine how much to deduct from this fund
                $deductAmount = min($fund->available_amount, $remainingLoanAmount);

                // Deduct the amount from the fund's available balance
                $fund->available_amount -= $deductAmount;
                $fund->save();

                // Log the transaction with the loan_id
                $transaction = LoanFundTransaction::create([
					'user_id' => auth()->user()->id,
                    'loan_fund_id' => $fund->id,
                    'loan_id'      => $loan->id,
                    'type'         => 'debit',
                    'amount'       => $deductAmount,
                    'description'  => $description,
                ]);

                $transactions[] = $transaction;
                $remainingLoanAmount -= $deductAmount;
            }

            return $transactions;
        });
    }

    /**
     * Collect a repayment for a loan by crediting the funds proportionally based on the original disbursement.
     *
     * @param Loan   $loan            The loan model instance being repaid.
     * @param float  $repaymentAmount The amount repaid.
     * @param string $description     Optional description for each transaction.
     *
     * @return array Returns an array of LoanFundTransaction records representing credit transactions.
     *
     * @throws Exception if no disbursement records are found for the loan.
     */
    public function collectRepayment(Loan $loan, CollectionTransaction $collectionTransaction, float $repaymentAmount, string $description = 'Loan repayment'): array
    {
        return DB::transaction(function () use ($loan, $collectionTransaction, $repaymentAmount, $description) {
            // Retrieve all disbursement transactions for this loan
            $disbursements = LoanFundTransaction::where('loan_id', $loan->id)
                ->where('type', 'debit')
                ->get();

            if ($disbursements->isEmpty()) {
                throw new Exception("No disbursement records found for this loan.");
            }

            // Calculate the total disbursed amount for the loan
            $totalDisbursed = $disbursements->sum('amount');

            // Prepare an array to collect the credit transactions
            $creditTransactions = [];

            // Allocate the repayment proportionally to each disbursement
            foreach ($disbursements as $disbursement) {
                // Calculate the share of this fund in the disbursement
                $proportionalAmount = ($disbursement->amount / $totalDisbursed) * $repaymentAmount;

                // Retrieve the corresponding loan fund
                $fund = $disbursement->loanFund;

                // Increase the fund's available amount
                $fund->available_amount += $proportionalAmount;
                $fund->save();

                // Record the credit transaction
                $creditTransaction = LoanFundTransaction::create([
					'user_id' => auth()->user()->id,
                    'loan_fund_id' => $fund->id,
                    'loan_id'      => $loan->id,
					'collection_transaction_id'      => $collectionTransaction->id,
                    'type'         => 'credit',
                    'amount'       => $proportionalAmount,
                    'description'  => $description,
                ]);

                $creditTransactions[] = $creditTransaction;
            }

            return $creditTransactions;
        });
    }
}
