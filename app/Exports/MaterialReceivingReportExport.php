<?php

namespace App\Exports;

use App\Enums\UnitOfMeasurement;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ReceiptEntryInventory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MaterialReceivingReportExport implements FromQuery, ShouldAutoSize, ShouldQueue, WithColumnFormatting, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    public $batchNo, $purchaseOrderId, $purchaseRequestId, $startDate, $endDate;

    public function forPurchaseRequest(?int $purchaseRequestId)
    {
        $this->purchaseRequestId = $purchaseRequestId;
        return $this;
    }

    public function forPurchaseOrder(?int $purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        return $this;
    }

    public function forBatch(?int $batchNo)
    {
        $this->batchNo = $batchNo;
        return $this;
    }

    public function forDates(?string $startDate, ?string $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        return $this;
    }

    public function query()
    {
        $receiptEntryInventories = ReceiptEntryInventory::query();
        if ($purchaseOrder = PurchaseOrder::find($this->purchaseOrderId)) {
            $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id');
            $receiptEntryInventories = $receiptEntryInventories->whereIn('purchase_order_item_id', $purchaseOrderItemIds);
        }
        if ($purchaseRequest = PurchaseRequest::find($this->purchaseRequestId)) {
            $purchaseOrder = PurchaseOrder::where('purchase_request_id', $purchaseRequest->id)->first();
            $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id');
            $receiptEntryInventories = $receiptEntryInventories->whereIn('purchase_order_item_id', $purchaseOrderItemIds);
        }
        if ($this->batchNo) {
            $receiptEntryInventories = $receiptEntryInventories->where('batch', $this->batchNo);
        }
        if (checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate)) {
            $receiptEntryInventories = $receiptEntryInventories
                ->whereBetween('received_at', [$this->startDate, $this->endDate]);
        }
        $receiptEntryInventories = $receiptEntryInventories->orderBy('purchase_order_item_id');
        return $receiptEntryInventories;
    }

    public function columnFormats(): array
    {
        return [
            'M:N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2
        ];
    }

    public function headings(): array
    {
        return [
            '*',
            'MRR DATE',
            'BATCH NO.',
            'PO ID',
            'PR ID',
            'MR ID',
            'SUPPLIER',
            'INVOICE NO.',
            'DR NO.',
            'ITEM DESCRIPTION',
            'QUANTITY',
            'UOM',
            'UNIT PRICE',
            'SELLING PRICE',
            'LOCATION',
            'NAME',
            'REMARKS',
            'BRANCH',
            'RECEIVED DATE',
            'DUE DATE',
            'BANK',
            'CHECK NO.'
        ];
    }

    public function map($receiptEntryInventory): array
    {
        return [
            null,
            $receiptEntryInventory->received_at ? $receiptEntryInventory->received_at->format('F d, Y') : null,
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
            object_get($receiptEntryInventory->item()->withTrashed()->select('price')->first(), 'price_with_tax'),
            null,
            null,
            null,
            null,
            $receiptEntryInventory->received_at->format('F d, Y'),
            PurchaseOrder::selectRaw("DATE_FORMAT(due_date_at, '%M %d, %Y') as due_date")->where(
                'id',
                object_get($receiptEntryInventory->purchaseOrderItem, 'purchase_order_id')
            )->pluck('due_date')->first(),
            $receiptEntryInventory->bank,
            $receiptEntryInventory->check_number
        ];
    }

    public function styles(Worksheet $worksheet)
    {
        return [
            'A:V' => [
                'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER],
                'font' => ['name' => 'Cambria', 'size' => 10]
            ],
            'K' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'M:N' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'A1:V1' => [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF3C5291']],
                'font' => ['color' => ['argb' => Color::COLOR_WHITE], 'size' => '12', 'bold' => 'true'],
                'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]
            ],
        ];
    }
}
