<?php

namespace App\Exports\Collection;

use App\Enums\CollectionPaymentStatus;
use App\Models\CollectionTransaction;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\Salesperson;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CollectionTransactionsExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStyles
{
    public $selectedCustomer;
    public $selectedSalesperson;
    public $selectedPaymentStatus;
    public $receiptNo;
    public $dueDateFilter;
    public $startingDate;
    public $endingDate;
    public $dueDateTypes;
    public $orderBy;
    public $displayFullyPaid;

    public function __construct()
    {
        $this->dueDateTypes = collect(['all', 'upcoming', 'no-due-date']);
    }

    public function forCustomer(?string $customer)
    {
        $this->selectedCustomer = $customer;
        return $this;
    }

    public function forSalesperson(?string $salesperson)
    {
        $this->selectedSalesperson = $salesperson;
        return $this;
    }

    public function forPaymentStatus(?string $paymentStatus)
    {
        $this->selectedPaymentStatus = $paymentStatus;
        return $this;
    }

    public function forReceiptNo(?string $receiptNo)
    {
        $this->receiptNo = $receiptNo;
        return $this;
    }

    public function forDueDateFilter(?string $dueDateFilter)
    {
        $this->dueDateFilter = $dueDateFilter;
        return $this;
    }

    public function forStartingDate(?string $startingDate)
    {
        $this->startingDate = $startingDate;
        return $this;
    }

    public function forEndingDate(?string $endingDate)
    {
        $this->endingDate = $endingDate;
        return $this;
    }

    public function forOrderBy(?string $orderBy)
    {
        $this->orderBy = $orderBy;
        return $this;
    }

    public function forDisplayFullyPaid(bool $displayFullyPaid)
    {
        $this->displayFullyPaid = $displayFullyPaid;
        return $this;
    }

    public function headings(): array
    {
        return [
            'CUSTOMER',
            'SI/DR NUMBER',
            'SOA GROUP',
            'SOURCE TYPE',
            'AMOUNT',
            'BALANCE',
            'DUE DATE',
            'DATE CREATED',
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
            object_get($collectionTransaction->collection->customer, 'name'),
            $referenceNumber,
            $collectionTransaction->collectionGroup->name ?? '',
            $transaction,
            $collectionTransaction->amount,
            $collectionTransaction->balance,
            Carbon::parse($collectionTransaction->due_date_at)->format('F j, Y'),
            $collectionTransaction->created_at->format('F j, Y'),
            $collectionTransaction->remarks
        ];
    }

    public function collection()
    {
        $collectionTransactions = CollectionTransaction::query();
        if (Customer::where('id', $this->selectedCustomer)->exists()) {
            $collectionTransactions = $collectionTransactions->whereHas('collection', function ($query) {
                $query->where('customer_id', $this->selectedCustomer);
            });
        }
        $collectionTransactions = $collectionTransactions->whereHasMorph('source', [Cart::class], function ($query) {
            if (Salesperson::where('id', $this->selectedSalesperson)->exists()) {
                $query->where('salesperson_id', $this->selectedSalesperson); 
            }
            if ($this->receiptNo) {
                $query->where(function ($query) {
                    $query->where('si_number', 'LIKE', '%' . $this->receiptNo . '%')
                        ->orWhere('dr_number', 'LIKE', '%' . $this->receiptNo . '%')
                        ->orWhere('po_number', 'LIKE', '%' . $this->receiptNo . '%');
                });
            }
        });
        
        if ($this->dueDateTypes->contains($this->dueDateFilter)) {  
            $collectionTransactions = $collectionTransactions->where('balance', '>', 0);
            switch ($this->dueDateFilter) {
                case 'upcoming':
                    $collectionTransactions = $collectionTransactions->whereNotNull('due_date_at');
                    break;
                case 'no-due-date':
                    $collectionTransactions = $collectionTransactions->whereNull('due_date_at');
                    break;
            }
        }
        if (in_array($this->selectedPaymentStatus, CollectionPaymentStatus::getValues())) {
            switch ($this->selectedPaymentStatus) {
                case CollectionPaymentStatus::FULLY_PAID:
                    $collectionTransactions = $collectionTransactions->whereHas('payments')
                        ->where('balance', 0);
                    break;
                case CollectionPaymentStatus::PARTIALLY_PAID:
                    $collectionTransactions = $collectionTransactions->whereHas('payments')
                        ->where('balance', '>', 0);
                    break;
                case CollectionPaymentStatus::UNPAID:
                    $collectionTransactions = $collectionTransactions->whereDoesntHave('payments');
            }
        }
        if (checkIfValidDate($this->startingDate) && checkIfValidDate($this->endingDate)) {
            $collectionTransactions = $collectionTransactions->whereDate($this->orderBy, '>=', $this->startingDate)
                ->whereDate($this->orderBy, '<=', $this->endingDate);
        }
        if ($this->displayFullyPaid) {
			$collectionTransactions->where('balance', 0)
                ->where('source_type', '!=', Payment::class)
                    ->where('source_type', '!=', CancelTransaction::class);
		} else {
			$collectionTransactions->where('balance', '>', 0);
		}
        return $collectionTransactions->orderBy($this->orderBy)->get();
    }
}
