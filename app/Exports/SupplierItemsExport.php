<?php

namespace App\Exports;

use App\Models\Supplier;
use App\Models\SupplierItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SupplierItemsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private $supplier;

    public function __construct(Supplier $supplier)
    {
        $this->supplier = $supplier;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'supplier_items.xlsx';

    /**
     * Prepare the supplier item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return SupplierItem::query()->where('supplier_id', $this->supplier->id)->orderBy('created_at');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Supplier',
            'Item',
            'Price',
        ];
    }

    /**
     * @var \App\Models\SupplierItem $supplierItem
     *
     * @return array
     */
    public function map($supplierItem): array
    {
        $supplierItemName = $supplierItem->item ? $supplierItem->item->name : 'N/A (Item Deleted)';

        return [
            $supplierItem->supplier->name,
            $supplierItemName,
            $supplierItem->price
        ];
    }
    
}
