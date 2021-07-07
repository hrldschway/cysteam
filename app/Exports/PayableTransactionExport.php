<?php

namespace App\Exports;

use App\Models\AccountPayable;
use App\Models\Payable;
use App\Models\Expense;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayableTransactionExport implements FromQuery, Responsable, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'PayableTransaction.xlsx';

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return PayableTransaction::query();
    }

    public function headings(): array
    {
        return [
            'Partner',
            'Transaction',
            'Amount',
            'Balance',
            'Due Date',
            'Created At',
        ];
    }

    protected function getSource($sourceClass) {
        return class_basename($sourceClass);
    }

    public function map($payableTransaction): array
    {
        $partner = $payableTransaction->source->partner 
            ? $payableTransaction->source->partner->name : null;

        switch ($payableTransaction->source_type) {
            case AccountPayable::class:
                $transaction = 'Account Payable (' . $payableTransaction->id . ')';
                break;
            case PurchaseOrder::class:
                $transaction = 'Account Payable (' . $payableTransaction->id . ')';
                break;
            case Expense::class:
                $transaction = 'Account Payable (' . $payableTransaction->id . ')';
                break;
        }

        return [
            $partner,
            $transaction,
            $payableTransaction->amount,
            $payableTransaction->balance,
            $payableTransaction->due_date_at,
            $payableTransaction->created_at,
        ];
    }
}
