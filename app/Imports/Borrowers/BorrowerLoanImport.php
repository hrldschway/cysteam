<?php

namespace App\Imports\Borrowers;

use App\Enums\BorrowerApplicationState;
use App\Enums\LoanState;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\CollectionGroup;
use App\Models\Loan;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class BorrowerLoanImport implements ShouldQueue, ToModel, WithCalculatedFormulas, WithChunkReading, WithHeadingRow, WithValidation
{
    use Importable;

    public $borrowerId;

    public function model($row)
    {
        $currentBorrowerId = Arr::get($row, 'name') ? Arr::get($row, 'name') : $this->borrowerId;
        $borrower = Borrower::select('borrowers.*')
            ->join('customers', 'customers.id', 'borrowers.customer_id')
            ->where('customers.name', $currentBorrowerId)
            ->first();
        if (Arr::get($row, 'name')) {
            $this->borrowerId = Arr::get($row, 'name');
        }
        if (
            $borrower && $hasNoExistingLoanNumber = Loan::where('loan_number', Arr::Get($row, 'loan_number'))->doesntExist()
        ) {
            $loan = new Loan([
                'borrower_id' => (int) $borrower->id,
                'loan_number' => Arr::get($row, 'loan_number'),
                'amount' => (float) Arr::get($row, 'principal_amount', 0),
                'balance' => (float) Arr::get($row, 'principal_amount', 0),
                'total_interest' => (float) Arr::get($row, 'total_interest', 0),
                'total_vat' => (float) Arr::get($row, 'total_vat', 0),
                'total_amount' => (float) Arr::get($row, 'total_amount'),
                'terms' => (float) Arr::get($row, 'paying_period_terms'),
                'net_proceeds' => (float) Arr::get($row, 'net_proceeds'),
                'state' => Arr::get($row, 'state_openfully_paid', LoanState::OPEN) ?? LoanState::OPEN
            ]);
            $loan->save();
            if ($loan->id) {
                $borrowerApplication = new BorrowerApplication([
                    'loan_id' => $loan->id,
                    'requested_amount' => (float) Arr::get($row, 'principal_amount'),
                    'is_requirement_submitted' => true,
                    'is_requirement_reviewed' => true,
                    'is_recommended' => true,
                    'recommended_amount' => (float) Arr::get($row, 'recommended_amount'),
                    'recommendation_message' => Arr::get($row, 'recommendation_message'),
                    'state' => BorrowerApplicationState::APPROVED,
                    'approved_amount' => (float) Arr::get($row, 'approved_amount'),
                    'released_date' => gmdate("Y-m-d", ((Arr::get($row, 'released_date') - 25569) * 86400)),
                    'received_date' => gmdate("Y-m-d", ((Arr::get($row, 'received_date') - 25569) * 86400))
                ]);
                $borrowerApplication->save();

                $collectionGroup = new CollectionGroup([
                    'name' => $loan->loan_number,
                    'customer_id' => $borrower->customer_id
                ]);
                $collectionGroup->save();
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function rules(): array
    {
        return [
            '*.principal_amount' => ['required', 'numeric'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            '*.principal_amount.required' => 'Fill out the principal amount.',
        ];
    }
}
