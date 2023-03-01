<?php

namespace App\Imports\Borrowers;

use App\Enums\BorrowerApplicationState;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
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

    public function model($row)
    {
        if ($hasBorrower = Borrower::where('id', Arr::get($row, 'id'))->exists()
            && $hasNoExistingLoanNumber = Loan::where('loan_number', Arr::Get($row, 'loan_number'))->doesntExist()
        ) {
            $loan = new Loan([
                'borrower_id' => (int) Arr::get($row, 'id'),
                'loan_number' => Arr::get($row, 'loan_number'),
                'amount' => Arr::get($row, 'principal_amount'),
                'total_interest' => Arr::get($row, 'total_interest'),
                'total_vat' => Arr::get($row, 'total_vat'),
                'total_amount' => Arr::get($row, 'total_amount'),
                'terms' => (float) Arr::get($row, 'paying_period_terms'),
                'net_proceeds' => Arr::get($row, 'net_proceeds'),
                'state' => Arr::get($row, 'state_openfully_paid')
            ]);
            $loan->save();
            if ($loan->id) {
                $borrowerApplication = new BorrowerApplication([
                    'loan_id' => $loan->id,
                    'requested_amount' => Arr::get($row, 'principal_amount'),
                    'is_requirement_submitted' => true,
                    'is_requirement_reviewed' => true,
                    'is_recommended' => true,
                    'recommended_amount' => Arr::get($row, 'recommended_amount'),
                    'recommendation_message' => Arr::get($row, 'recommendation_message'),
                    'state' => BorrowerApplicationState::APPROVED,
                    'approved_amount' => Arr::get($row, 'approved_amount'),
                    'released_date' => Arr::get($row, 'released_date'),
                    'received_date' => Arr::get($row, 'received_date')
                ]);
                $borrowerApplication->save();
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
