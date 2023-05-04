<?php

namespace App\Exports\CollectionTransaction;

use App\Models\CollectionTransaction;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\Customer;
use App\Models\Debt;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyCollectionTransactionExport implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStyles
{
    private $fileName, $sourceTypes = [Cart::class];
    private $date;

    public function __construct()
    {
        $this->fileName = $this->getFileName();
    }

    protected function getFileName()
    {
        return 'Transactions for ' . Carbon::today()->format('F j Y') . '.xlsx';
    }

    public function forSourceTypes(?array $sourceTypes = [Cart::class])
    {
        $this->sourceTypes = $sourceTypes;
        return $this;
    }

    public function forDate(?string $date)
    {
        $this->date = $date;
        return $this;
    }

    public function headings(): array
    {
        return [
            'CUSTOMER',
            'SI/DR NUMBER',
            'SOURCE TYPE',
            'AMOUNT',
            'BALANCE',
            'TRANSACTION DATE',
            'DUE DATE',
            'REMARKS'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D:E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('B:C')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('F:G')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
    }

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
            Customer::selectRaw('COALESCE(name, personnel_name, company) AS customer')
                ->where(
                    'id',
                    Collection::select('customer_id')
                        ->where('id', $collectionTransaction->collection_id)
                        ->pluck('customer_id')
                        ->first()
                )
                ->pluck('customer')
                ->first(),
            $referenceNumber,
            $transaction,
            $collectionTransaction->amount,
            $collectionTransaction->balance,
            $collectionTransaction->created_at->format('F j, Y'),
            Carbon::parse($collectionTransaction->due_date_at)->format('F j, Y'),
            $collectionTransaction->remarks
        ];
    }

    public function query()
    {
        $collectionTransactions = CollectionTransaction::query();
        $collectionTransactions = $collectionTransactions->whereIn(
            'collection_transactions.source_type',
            $this->sourceTypes
        )
            ->whereDate(
                'collection_transactions.created_at',
                $this->date ?? Carbon::today()->format('Y-m-d')
            );
        return $collectionTransactions->orderBy('collection_transactions.due_date_at');
    }
}
