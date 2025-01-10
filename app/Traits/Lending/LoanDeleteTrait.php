<?php
namespace App\Traits\Lending;

use App\Models\CollectionTransaction;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

trait LoanDeleteTrait
{
    public function deleteLoanAndAssociatedRecords($loanId)
    {
        try {
            DB::beginTransaction();
            $loan = Loan::find($loanId);

            DB::table('collaterals')->where('loan_id', $loanId)->delete();
            DB::table('loan_guarantors')->where('loan_id', $loanId)->delete();
            DB::table('loan_deduction')->where('loan_id', $loanId)->delete();
            DB::table('borrower_applications')->where('loan_id', $loanId)->delete();
            DB::table('cancel_transactions')->whereIn(
                'source_id',
                DB::table('collection_transactions')->select('id')->where('loan_id', $loanId)
                    ->pluck('id')
            )->where('source_type', CollectionTransaction::class)->delete();
            DB::table('receipt_loan_balances')->whereIn(
                'collection_transaction_id',
                DB::table('collection_transactions')->select('id')->where('loan_id', $loanId)
                    ->pluck('id')
            )->delete();
            DB::table('deductions')->whereIn(
                'collection_transaction_id',
                DB::table('collection_transactions')->select('id')->where('loan_id', $loanId)
                    ->pluck('id')
            )->delete();
            DB::table('payments')->whereIn(
                'collection_transaction_id',
                DB::table('collection_transactions')->select('id')->where('loan_id', $loanId)
                    ->pluck('id')
            )->delete();
            DB::table('collection_transactions')->whereIn(
                'reference_id',
                DB::table('collection_transactions')->select('id')->where('loan_id', $loanId)
                    ->pluck('id')
            )->delete();
            DB::table('collection_transactions')->where('loan_id', $loanId)->delete();
            DB::table('collection_groups')->where('name', $loan->loan_number)->delete();
            DB::table('amortization_schedules')->where('loan_id', $loanId)->delete();
            DB::table('files')->where('file_type', Loan::class)->where('file_id', $loanId)->delete();
            DB::table('comments')->where('commentable_type', Loan::class)->where('commentable_id', $loanId)->delete();

            redirect()->route('borrowers.show', $loan->borrower_id);

            $loan->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'The loan was successfully deleted.',
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }
    }
}
