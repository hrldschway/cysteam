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
            'Customer',
            'Extension Name',
            'Transaction',
            'Reference Number',
            'Amount',
            'Balance',
            'Due Date',
            'created at',
        ];
    }

    /**
    * @var \App\Models\Collection $collection
     *
     * @return array
     */
    // public function map($collectionTransaction): array
    public function map($collection): array
    {
        $collectionTransactions = CollectionTransaction::where('collection_id', $collection->id)->orderByDesc('created_at')->get();

        $export = [];
        foreach ($collectionTransactions as $collectionTransaction) {
            switch ($collectionTransaction->source_type) {
                case "App\Models\Cart":
                    $transaction = 'Cart(' . $collectionTransaction->id . ')';
                    $amount = $collectionTransaction->amount;
                    $balance = $collectionTransaction->balance;
                    if ($collectionTransaction->source->si_number) {
                        $referenceNumber = 'SI No.  ' . $collectionTransaction->source->si_number;
                    } elseif ($collectionTransaction->source->dr_number) {
                        $referenceNumber = 'DR No.  ' . $collectionTransaction->source->dr_number;
                    } else {
                        $referenceNumber = 'Ref No.  ' . $collectionTransaction->source->reference_number;
                    }
                    break;
                case "App\Models\Debt":
                    $transaction = 'Debt(' . $collectionTransaction->id . ')';
                    $amount = $collectionTransaction->amount;
                    $balance = $collectionTransaction->balance;
                    $referenceNumber = '';
                    break;
                case "App\Models\Payment":
                    $transaction = 'Payment';
                    $amount = -$collectionTransaction->amount;
                    $balance = '';

                    $reference = CollectionTransaction::find($collectionTransaction->reference_id);
                    if ($reference->source_type == "App\Models\Cart") {
                        $source = 'Cart';
                    } else {
                        $source = 'Debt';
                    }

                    $referenceNumber = 'Payment to ' . $source . "(" . $collectionTransaction->reference_id . ")";
                    break;
            }

            $export[] = [
                $collection->customer->company,
                $collection->customer->extension_name ? $collection->customer->extension_name : ' ',
                $transaction,
                $referenceNumber,
                $amount,
                $balance,
                $collectionTransaction->due_date_at,
                $collectionTransaction->created_at,
            ];
        }

        return $export;
    }
}
