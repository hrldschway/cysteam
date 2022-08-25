<?php

namespace App\Exports;

use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\Debt;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StatementOfAccountExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    private $fileName = 'statement_of_account_with_salesperson.xlsx';

    public function query()
    {
        return CollectionTransaction::whereNotNull('due_date_at')
                ->whereHasMorph('source', [Cart::class, Debt::class])
                ->when($this->request->salesPerson != 'All', function ($query) {
                    $query->whereHasMorph('source', [Cart::class], function ($query) {
                        $query->whereHas('salesman', function ($query) {
                            $query->where('name', $this->request->salesPerson);
                        });
                    });
                })->whereDate('created_at', '>=' , $this->request->startDate)
                ->whereDate('created_at', '<=' , $this->request->endDate)
                ->where('balance', '>', 0)
                ->orderBy('due_date_at');
    }

    public function headings(): array
    {
        return [
            'Customer',
            'SI/DR Number',
            'Source Type',
            'Balance',
            'Due Date',
        ];
    }

    protected function getSource($sourceClass) {
        return class_basename($sourceClass);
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
            $collectionTransaction->collection->customer->name,
            $referenceNumber,
            $transaction,
            $collectionTransaction->balance,
            date('F j, Y', strtotime($collectionTransaction->due_date_at)),
        ];
    }
}
