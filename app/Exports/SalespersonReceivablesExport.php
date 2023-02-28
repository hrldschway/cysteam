<?php

namespace App\Exports;

use App\Models\CollectionTransaction;
use App\Models\Salesperson;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Cart;
use App\Models\Debt;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalespersonReceivablesExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    private $salesperson;

    public function __construct(Request $request, Salesperson $salesperson)
    {
        $this->request = $request;
        $this->salesperson = $salesperson;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'salesperson-receivables.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        $collectionTransactions = CollectionTransaction::whereNotNull('due_date_at')
            ->whereHasMorph('source', [Cart::class, Debt::class])
                ->whereHasMorph('source', [Cart::class], function ($query) {
                    $query->whereHas('salesperson', function ($query) {
                        $query->where('id', $this->request->salesperson->id);
                    });
                });

        if (checkIfValidDate($this->request->startDate) && checkIfValidDate($this->request->endDate)) {
            $collectionTransactions = $collectionTransactions->whereBetween(
                'created_at',
                [$this->request->startDate, $this->request->endDate]
            );
        }

        $collectionTransactions = $collectionTransactions->where('balance', '>', 0)
            ->orderBy('id');

        return $collectionTransactions;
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
            'Transaction',
            'Amount',
            'Balance',
            'Due Date at',
            'Remarks',
            'Created at'
        ];
    }

    /**
     * @var \App\Models\CollectionTransaction $collectionTransaction
     *
     * @return array
     */
    public function map($collectionTransaction): array
    {
        switch ($collectionTransaction->source_type) {
            case Cart::class:
                $transaction = 'Cart (' . $collectionTransaction->collection->id . ')';
                if ($collectionTransaction->source->si_number) {
                    $referenceNumber = 'SI No. :  ' . $collectionTransaction->source->si_number;
                } elseif ($collectionTransaction->source->dr_number) {
                    $referenceNumber = 'DR No. :  ' . $collectionTransaction->source->dr_number;
                } else {
                    $referenceNumber = 'Ref No. :  ' . $collectionTransaction->source->reference_number;
                }
                break;
            case Debt::class:
                $transaction = 'Debt(' . $collectionTransaction->id . ')';
                $referenceNumber = '';
                break;
        }

        return [
            object_get($collectionTransaction->collection->customer, 'name'),
            $referenceNumber,
            $collectionTransaction->amount,
            $collectionTransaction->balance,
            date('F j, Y', strtotime($collectionTransaction->due_date_at)),
            $collectionTransaction->remarks,
            date('F j, Y', strtotime($collectionTransaction->created_at)),
        ];
    }
}
