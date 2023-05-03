<?php

namespace App\Exports;

use App\Models\AmortizationSchedule;
use App\Models\CancelTransaction;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\LoanPenalty;
use App\Models\Payment;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\NumberFormat as StyleNumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CollectionExport implements FromQuery, Responsable, WithColumnFormatting, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    private Collection $collection;

    private $selectedFilter;

    private $selectedCollectionGroup;

    public function __construct($collection, $selectedFilter = 'All', $selectedCollectionGroup = 'All', Request $request)
    {
        $this->request = $request;
        $this->collection = $collection;
        $this->selectedFilter = Str::lower($selectedFilter);
        $this->selectedCollectionGroup = $selectedCollectionGroup;
        $this->fileName = $this->getFileName($collection);
    }

    private $fileName = 'collection.xlsx';

    private function getFileName(Collection $collection): string
    {
        $customerName = Customer::selectRaw('COALESCE(name, personnel_name) AS customer')
            ->where('id', $collection->customer_id)
            ->pluck('customer')
            ->first();
        return 'Transactions of ' . $customerName . '.xlsx';
    }

    public function query()
    {
        $collectionTransactions = $this->collection->collectionTransactions();

        switch ($this->selectedFilter) {
            case 'payment':
                $collectionTransactions = $collectionTransactions->where('source_type', Payment::class);
                break;
            case 'unpaid':
                $collectionTransactions = $collectionTransactions->where('balance', '!=', 0)
                    ->where('source_type', '!=', Payment::class);
                break;
        }

        if ($isCollectionGroupExists = CollectionGroup::where('id', $this->selectedCollectionGroup)->exists()) {
            $collectionTransactions = $collectionTransactions->where('collection_group_id', $this->selectedCollectionGroup);
        }

        if (checkIfValidDate($this->request->startDate) && checkIfValidDate($this->request->endDate)) {
            $collectionTransactions = $collectionTransactions->whereBetween(
                'created_at',
                [$this->request->startDate, $this->request->endDate]
            );
        }

        $collectionTransactions = $collectionTransactions
            ->where('source_type', '!=', CancelTransaction::class)
            ->orderByDesc('created_at');

        return $collectionTransactions;
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Name',
            'Transaction',
            'Reference Number',
            'Collection Group',
            'Amount',
            'Balance',
            'Due Date',
            'Created At',
        ];
    }

    protected function getSource($sourceClass)
    {
        return class_basename($sourceClass);
    }

    public function columnFormats(): array
    {
        return [
            'F:G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'H:I' => NumberFormat::FORMAT_DATE_XLSX15
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            'A1:I1' => ['alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]],
            'H:I' => ['alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]]
        ];
    }

    public function map($collectionTransaction): array
    {
        $transaction = null;
        $referenceNumber = null;
        $collectionGroup = null;
        $amount = 0;
        $balance = 0;
        switch ($collectionTransaction->source_type) {
            case Cart::class:
                $transaction = 'Cart(' . $collectionTransaction->id . ')';
                $collectionGroup = object_get($collectionTransaction->collectionGroup, 'name');
                $amount = $collectionTransaction->amount;
                $balance = $collectionTransaction->balance;
                if ($collectionTransaction->source->si_number) {
                    $referenceNumber = 'SI No.:  ' . $collectionTransaction->source->si_number;
                } elseif ($collectionTransaction->source->dr_number) {
                    $referenceNumber = 'DR No.:  ' . $collectionTransaction->source->dr_number;
                } else {
                    $referenceNumber = 'Ref No.:  ' . $collectionTransaction->source->reference_number;
                }
                break;
            case Debt::class:
                $transaction = 'Debt(' . $collectionTransaction->id . ')';
                $collectionGroup = object_get($collectionTransaction->collectionGroup, 'name');
                $amount = $collectionTransaction->amount;
                $balance = $collectionTransaction->balance;
                $referenceNumber = '';
                break;
            case Payment::class:
                $transaction = 'Payment';
                $collectionGroup = object_get($collectionTransaction->collectionGroup, 'name');
                $amount = -$collectionTransaction->amount;
                $balance = '';

                $reference = CollectionTransaction::find($collectionTransaction->reference_id);
                $source = $this->getSource($reference->source_type);
                $referenceNumber = 'Payment to ' . $source . "(" . $collectionTransaction->reference_id . ")";
                break;

            case LoanPenalty::class:
                $transaction = 'Loan Penalty';
                $collectionGroup = object_get($collectionTransaction->collectionGroup, 'name');
                $amount = $collectionTransaction->amount;
                $balance = $collectionTransaction->balance;
                break;

            case AmortizationSchedule::class:
                $transaction = 'Amortization Schedule';
                $collectionGroup = object_get($collectionTransaction->collectionGroup, 'name');
                $amount = $collectionTransaction->amount;
                $balance = $collectionTransaction->balance;
                break;
        }

        return [
            $this->collection->customer->company,
            $this->collection->customer->personnel_name ? $this->collection->customer->personnel_name : ' ',
            $transaction,
            $referenceNumber,
            $collectionGroup,
            $amount,
            $balance,
            Date::dateTimeToExcel($collectionTransaction->due_date_at),
            Date::dateTimeToExcel($collectionTransaction->created_at),
        ];
    }
}
