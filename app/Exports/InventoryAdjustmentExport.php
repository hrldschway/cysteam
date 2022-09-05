<?php

namespace App\Exports;

use App\Models\InventoryAdjustment;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class InventoryAdjustmentExport implements FromQuery, Responsable, ShouldAutoSize, WithHeadings, WithMapping, WithDrawings, WithCustomStartCell
{
    use Exportable;

    private $fileName;

    private Request $request;

    private $adjustmentType;

    public function __construct(Request $request, $adjustmentType = 'All')
    {
        $this->fileName = $this->generateFileName();
        $this->adjustmentType = $adjustmentType;
        $this->request = $request;
    }

    private function generateFileName()
    {
        return '(' . date('F j, Y') . ') inventory_adjustment.xlsx';
    }

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        $adjustmentType = $this->request->adjustmentType;

        return InventoryAdjustment::when($this->request->startDate && $this->request->endDate, function($query) {
            $query->whereDate('created_at', '>=', $this->request->startDate)
                ->whereDate('created_at', '<=', $this->request->endDate);
        })->when($adjustmentType != 'All', function($query) use($adjustmentType) {
            $query->where('adjustment_type', $adjustmentType);
        })->orderByDesc('created_at');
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
            'Date',
            'Quantity',
            'Adjustment Type',
            'Transaction Type',
            'Reason',
            'User'
        ];
    }

    /**
     * @var \App\Models\InventoryAdjustment $inventoryAdjustment
     *
     * @return array
     */
    public function map($inventoryAdjustment): array
    {
        return [
            $inventoryAdjustment->item->name_with_brand,
            $inventoryAdjustment->date,
            $inventoryAdjustment->quantity,
            $inventoryAdjustment->adjustment_type,
            $inventoryAdjustment->transaction_type,
            $inventoryAdjustment->reason,
            $inventoryAdjustment->user->name
        ];
    }
}
