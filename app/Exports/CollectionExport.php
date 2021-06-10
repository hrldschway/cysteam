<?php

namespace App\Exports;

use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PHPUnit\TextUI\XmlConfiguration\CodeCoverage\Report\Php;

class CollectionExport implements FromQuery, Responsable, WithHeadings, WithMapping
{
    use Exportable;

    private $customer;

    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'collection.xlsx';

    /**
     * Prepare the CollectionTransaction model for querying.
     *
     * @return void
     */
    public function query()
    {
        // return CollectionTransaction::query();
        return Collection::query()->where('customer_id', $this->customer->id);
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Id',
            'Transaction',
            'Reference Number',
            'Amount',
            'Balance',
            'Due Date',
            'created at',
        ];
    }

    /**
    //  * @var \App\Models\CollectionTransaction $collectionTransaction
    * @var \App\Models\Collection $collection
     *
     * @return array
     */
    // public function map($collectionTransaction): array
    public function map($collection): array
    {
        $collectionTransactions = CollectionTransaction::where('collection_id', $collection->id)->get();

        $export = [];
        foreach ($collectionTransactions as $collectionTransaction) {
            switch ($collectionTransaction->source_type) {
                case "App\Models\Cart":
                    $transaction = 'Cart';
                    $amount = $collectionTransaction->amount;
                    $balance = $collectionTransaction->balance;
                    if ($collectionTransaction->source->si_number) {
                        $referenceNumber = $collectionTransaction->source->si_number;
                    } elseif ($collectionTransaction->source->dr_number) {
                        $referenceNumber = $collectionTransaction->source->dr_number;
                    } else {
                        $referenceNumber = $collectionTransaction->source->reference_number;
                    }
                    break;
                case "App\Models\Debt":
                    $transaction = 'Debt';
                    $amount = $collectionTransaction->amount;
                    $balance = $collectionTransaction->balance;
                    $referenceNumber = '';
                    break;
                case "App\Models\Payment":
                    $transaction = 'Payment';
                    $amount = -$collectionTransaction->amount;
                    $balance = '';
                    $referenceNumber = 'Payment to '  . $collectionTransaction->reference_id;

                    // if ($collectionTransaction->source->si_number) {
                    //     $referenceNumber = $collectionTransaction->source->si_number;
                    // } elseif ($collectionTransaction->source->dr_number) {
                    //     $referenceNumber = $collectionTransaction->source->dr_number;
                    // } else {
                    //     $referenceNumber = $collectionTransaction->source->reference_number;
                    // }
                    break;
            }

            // $dueDate = $collectionTransaction->due_date_at;
            // $createdAt = $collectionTransaction->created_at;

            $export[] = [
                $collectionTransaction->id,
                $transaction,
                $referenceNumber,
                $amount,
                $balance,
                $collectionTransaction->due_date_at,
                $collectionTransaction->created_at,
            ];
        }

        return $export;

        // return [
        //    $collectionTransaction->source_type,
        //    $collectionTransaction->$collectionTransaction->source->si_number ?              $collectionTransaction->$collectionTransaction->source->dr_number: '',  ($collectionTransaction->source->reference_number) ? $collectionTransaction->source : null,
        //    $collectionTransaction->amount,
        //    $collectionTransaction->balance,
        //    $collectionTransaction->due_date_at,
        //    $collectionTransaction->created_at,
        // ];
    }
}
