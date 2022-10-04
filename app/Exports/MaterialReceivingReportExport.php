<?php

namespace App\Exports;

use App\Enums\UnitOfMeasurement;
use App\Models\ReceiptEntryInventory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MaterialReceivingReportExport implements FromQuery, ShouldAutoSize, ShouldQueue, WithHeadings, WithMapping
{
    use Exportable;

    public function query()
    {
        return ReceiptEntryInventory::query();
    }

    public function headings(): array
    {
        return [
            '*',
            'MRR Date',
            'Batch No',
            'PO ID',
            'PR ID',
            'MR ID',
            'Supplier',
            'Invoice No',
            'DR No',
            'Item Description',
            'Quantity',
            'UOM',
            'Unit Price',
            'Location',
            'Name',
            'Remarks',
            'Branch'
        ];
    }

    public function map($receiptEntryInventory): array
    {
        return [
            '',
            null,
            $receiptEntryInventory->batch,
            $receiptEntryInventory->purchase_order_id,
            $receiptEntryInventory->purchase_request_id,
            null,
            object_get($receiptEntryInventory->supplier, 'name'),
            object_get($receiptEntryInventory->payableTransaction, 'invoice_number'),
            null,
            object_get($receiptEntryInventory->item, 'name'),
            number_format($receiptEntryInventory->quantity, 2),
            UnitOfMeasurement::PIECE,
            $receiptEntryInventory->purchase_price,
            null,
            null,
            null,
            null
        ];
    }
}
