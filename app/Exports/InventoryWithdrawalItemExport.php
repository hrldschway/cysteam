<?php

namespace App\Exports;

use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class InventoryWithdrawalItemExport implements FromQuery, Responsable, ShouldAutoSize, WithHeadings, WithMapping, WithDrawings, WithCustomStartCell
{
    use Exportable;

    private $inventoryWithdrawal;

    public function __construct(InventoryWithdrawal $inventoryWithdrawal)
    {
        $this->inventoryWithdrawal = $inventoryWithdrawal;
    }

    private $fileName = 'Inventory Withdrawal.xlsx';

    public function query()
    {
        return InventoryWithdrawalItem::query()->where('inventory_withdrawal_id', $this->inventoryWithdrawal->id)->orderBy('created_at');
    }

    public function drawings()
    {
        $drawing = new WorksheetDrawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        if (file_exists(public_path(env('COMPANY_LOGO')))) {
            $drawing->setPath( public_path(env('COMPANY_LOGO')) );
        } else {
            $drawing->setPath(public_path('/images/logo/SD/CYSTEAM-official.png'));
        }
        $drawing->setHeight(60);
        $drawing->setCoordinates('A2');

        return $drawing;
    }

    public function startCell(): string
    {
        return 'A5';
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
            'Quantity',
            'Cost',
            'Total Amount',
        ];
    }

    /**
     * @var \App\Models\Payable $payable
     *
     * @return array
     */
    public function map($inventoryWithdrawalItem): array
    {
        $brand = $inventoryWithdrawalItem->item->brand ? ' (' . $inventoryWithdrawalItem->item->brand->name . ')' : '';
        $item = $inventoryWithdrawalItem->item->name . $brand;

        $purchasePrice =  round($inventoryWithdrawalItem->item->purchase_price, 2 );
        $totalAmount = $inventoryWithdrawalItem->quantity * $inventoryWithdrawalItem->item->purchase_price;

        return [
            $item,
            $inventoryWithdrawalItem->quantity,
            $purchasePrice ? $purchasePrice : '0',
            $totalAmount ? $totalAmount : '0'
        ];
    }
}
