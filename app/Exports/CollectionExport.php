<?php

namespace App\Exports;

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
        return CollectionTransaction::query();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Transaction',
            'Reference Number',
            'Amount',
            'Balance',
            'Due Date',
            'created at',
        ];
    }

    /**
     * @var \App\Models\CollectionTransaction $collectionTransaction
     *
     * @return array
     */
    public function map($collectionTransaction): array
    {
        return [
           $collectionTransaction->source_type,
        //    $collectionTransaction->$collectionTransaction->source->si_number ?              $collectionTransaction->$collectionTransaction->source->dr_number: '',  ($collectionTransaction->source->reference_number) ? $collectionTransaction->source : null,
           $collectionTransaction->amount,
           $collectionTransaction->balance,
           $collectionTransaction->due_date_at,
           $collectionTransaction->created_at,
        ];
    }
}
