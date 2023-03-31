<?php

namespace App\Exports;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class PurchaseOrderExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'PURCHASE-ORDERS.xlsx';

    public function query()
    {
        $purchaseOrders = PurchaseOrder::searchPurchaseOrders($this->request->search)
        ->when($this->request->selectedState != 'All', function ($query) {
            $query->where('state', $this->request->selectedState);
        })->when(checkIfValidDate($this->request->startDateRange) && checkIfValidDate($this->request->endDateRange), function ($query) {
            $query->whereBetween(
                'due_date_at',
                [$this->request->startDateRange, $this->request->endDateRange]
            );
        })->when($this->request->selectedSupplier != 'All', function ($query) {
            $query->where('supplier_id', $this->request->selectedSupplier);
        });

        if (PurchaseOrder::where('terms', $this->request->selectedTerm)->exists()) {
            $purchaseOrders = $purchaseOrders->where('terms', $this->request->selectedTerm);
        }

        $purchaseOrders = $purchaseOrders->orderByDesc('created_at');

        return $purchaseOrders;
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Purchase Order No.',
            'Name',
            'Supplier',
            'Total Amount',
            'Terms',
            'Due Date',
            'State',
        ];
    }

    /**
     * @var \App\Models\PurchaseOrder $purchaseOrder
     *
     * @return array
     */
    public function map($purchaseOrder): array
    {
        return [
            $purchaseOrder->purchase_order_no,
            $purchaseOrder->name,
            $purchaseOrder->supplier->name,
            $purchaseOrder->total_amount,
            $purchaseOrder->terms,
            $purchaseOrder->due_date_at,
            $purchaseOrder->state
        ];
    }
}
