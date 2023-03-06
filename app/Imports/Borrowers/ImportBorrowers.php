<?php

namespace App\Imports\Borrowers;

use App\Enums\ModeOfPayment;
use App\Models\Borrower;
use App\Models\Collection;
use App\Models\Customer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ImportBorrowers implements ShouldQueue, ToModel, WithCalculatedFormulas, WithChunkReading, WithHeadingRow
{
    use Importable;

    public function model(array $row)
    {
        if ($noExistingCustomerRecord = Customer::where('first_name', Arr::get($row, 'first_name'))
            ->where('middle_name', Arr::get($row, 'middle_name'))
            ->where('last_name', Arr::get($row, 'last_name'))
            ->doesntExist()
            && $hasNoExistingBorrowerNo = Borrower::where(
                'borrower_no',
                Arr::get($row, 'customer_number')
            )->doesntExist()
        ) {
            $customer = new Customer([
                'first_name' => Arr::get($row, 'first_name'),
                'middle_name' => Arr::get($row, 'middle_name'),
                'last_name' => Arr::get($row, 'last_name'),
                'name' => Str::of(Arr::get($row, 'first_name'))->trim() . ' '
                    . Str::of(Arr::get($row, 'middle_name'))->trim() . ' '
                    . Str::of(Arr::get($row, 'last_name'))->trim(),
                'company' => Arr::get($row, 'company'),
                'contact_number' => Str::replace('-', '', Arr::get($row, 'contact_number')),
                'email' => Arr::get($row, 'email'),
                'street' => Arr::get($row, 'address'),
                'mode_of_payment' => Arr::get($row, 'mode_of_payment', ModeOfPayment::CREDIT)
            ]);
            $customer->save();
            if ($customer->id) {
                $borrower = new Borrower([
                    'customer_id' => $customer->id,
                    'borrower_no' => Arr::get($row, 'customer_number'),
                    'working_status' => Arr::get($row, 'working_status')
                ]);
                $borrower->save();

                $collection = new Collection([
                    'customer_id' => $customer->id,
                    'balance' => 0,
                    'last_payment' => 0
                ]);
                $collection->save();
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
