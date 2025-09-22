<?php

namespace App\Exports;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Carbon\Carbon;

class CancelledTransactionsExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    use Exportable;

    protected $search;
    protected $dateFilter;
    protected $sortField;
    protected $sortDirection;

    public function __construct($search = null, $dateFilter = null, $sortField = 'cancelled_at', $sortDirection = 'desc')
    {
        $this->search = $search;
        $this->dateFilter = $dateFilter;
        $this->sortField = $sortField;
        $this->sortDirection = $sortDirection;
    }

    public function query()
    {
        $query = CollectionTransaction::query()
            ->with(['collection.customer', 'cancelTransaction.user'])
            ->where('type', CollectionTransactionType::CANCEL);

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('cancelTransaction.user', function ($userQuery) {
                    $userQuery->where('name', 'LIKE', '%' . $this->search . '%');
                })
                ->orWhereHas('collection.customer', function ($customerQuery) {
                    $customerQuery->where('name', 'LIKE', '%' . $this->search . '%');
                })
                ->orWhere('id', 'LIKE', '%' . $this->search . '%');
            });
        }

        // Apply date filter
        if ($this->dateFilter) {
            switch ($this->dateFilter) {
                case 'today':
                    $query->whereDate('cancelled_at', Carbon::today())
                          ->whereNotNull('cancelled_at');
                    break;
                case 'week':
                    $query->whereBetween('cancelled_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                          ->whereNotNull('cancelled_at');
                    break;
                case 'month':
                    $query->whereMonth('cancelled_at', Carbon::now()->month)
                          ->whereYear('cancelled_at', Carbon::now()->year)
                          ->whereNotNull('cancelled_at');
                    break;
                case 'year':
                    $query->whereYear('cancelled_at', Carbon::now()->year)
                          ->whereNotNull('cancelled_at');
                    break;
            }
        }

        // Apply sorting
        switch ($this->sortField) {
            case 'customer':
                $query->join('collections', 'collection_transactions.collection_id', '=', 'collections.id')
                      ->join('customers', 'collections.customer_id', '=', 'customers.id')
                      ->orderBy('customers.name', $this->sortDirection)
                      ->select('collection_transactions.*');
                break;
            case 'amount':
                $query->orderBy('amount', $this->sortDirection);
                break;
            case 'cancelled_at':
            default:
                $query->orderByRaw('cancelled_at IS NULL, cancelled_at ' . $this->sortDirection);
                break;
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Transaction ID',
            'Customer Name',
            'Amount (PHP)',
            'Due Date',
            'Cancelled Date',
            'Cancelled By',
            'Cancellation Reason',
            'Created At',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->id,
            $transaction->collection->customer->name ?? 'N/A',
            $transaction->amount ?? 0,
            $transaction->due_date_at ? Carbon::parse($transaction->due_date_at)->format('Y-m-d H:i:s') : 'N/A',
            $transaction->cancelled_at ? Carbon::parse($transaction->cancelled_at)->format('Y-m-d H:i:s') : 'N/A',
            $transaction->cancelTransaction->user->name ?? 'N/A',
            $transaction->remarks ?? 'No reason specified',
            $transaction->created_at ? Carbon::parse($transaction->created_at)->format('Y-m-d H:i:s') : 'N/A',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2, // Amount column
            'D' => NumberFormat::FORMAT_DATE_DATETIME, // Due Date
            'E' => NumberFormat::FORMAT_DATE_DATETIME, // Cancelled Date
            'H' => NumberFormat::FORMAT_DATE_DATETIME, // Created At
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
            
            // Add borders to all cells
            'A1:H' . ($sheet->getHighestRow()) => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ],
            
            // Set background color for header
            'A1:H1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFE2E3E5',
                    ],
                ],
            ],
            
            // Center align specific columns
            'A:A' => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]],
            
            // Right align amount column
            'C:C' => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT]],
        ];
    }
}