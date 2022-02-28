<?php

namespace App\Exports;

use App\Models\InventoryCountDiscrepancy;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryCountDiscrepancyExport implements FromQuery, Responsable, ShouldAutoSize, WithHeadings, WithMapping
{
    use Exportable;

    private $fileName;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->fileName = $this->generateFileName();
        $this->request = $request;
    }

    private function generateFileName()
    {
        return '(' . date('F j, Y') . ') inventory_count_discrepancy.xlsx';
    }

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return InventoryCountDiscrepancy::when($this->request->start && $this->request->end, function($query) {
            $query->whereDate('date', '>=', $this->request->start)
                ->whereDate('date', '<=', $this->request->end);
        })->orderByDesc('date');
    }

    
    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Item',
            'System Quantity',
            'Cost',
            'Date',
            'Actual Quantity',
            'Discrepancy'
        ];
    }

    /**
     * @var \App\Models\InventoryCountDiscrepancy $inventoryCountDiscrepancy
     *
     * @return array
     */
    public function map($inventoryCountDiscrepancy): array
    {
        return [
            $inventoryCountDiscrepancy->item->name_with_brand,
            $inventoryCountDiscrepancy->quantity,
            $inventoryCountDiscrepancy->inventory ? $inventoryCountDiscrepancy->inventory->purchase_price : null,
            $inventoryCountDiscrepancy->date,
            $inventoryCountDiscrepancy->actual_inventory,
            $inventoryCountDiscrepancy->discrepancy
        ];
    }
}
