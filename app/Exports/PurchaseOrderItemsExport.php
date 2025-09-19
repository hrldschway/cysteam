<?php

namespace App\Exports;

use App\Models\PurchaseOrderItem;
use App\Models\CompanyDetail;
use App\Enums\CompanyDetailType;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class PurchaseOrderItemsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithDrawings, WithCustomStartCell, WithEvents
{
    use Exportable;

    private $search;
    private $sortBy;
    private $sortDirection;
    private $startDateRange;
    private $endDateRange;
    private $selectedDeliveryStatus;

    public function __construct($search = '', $sortBy = 'created_at', $sortDirection = 'desc', $startDateRange = null, $endDateRange = null, $selectedDeliveryStatus = 'All')
    {
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDirection = $sortDirection;
        $this->startDateRange = $startDateRange;
        $this->endDateRange = $endDateRange;
        $this->selectedDeliveryStatus = $selectedDeliveryStatus;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'PURCHASE-ORDER-ITEMS.xlsx';

    public function query()
    {
        $query = PurchaseOrderItem::with('purchaseOrder.supplier', 'item', 'receiptEntryInventories');

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('purchaseOrder', function ($subQ) {
                    $subQ->where('purchase_order_no', 'like', '%' . $this->search . '%');
                })->orWhereHas('item', function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('purchaseOrder.supplier', function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->startDateRange && $this->endDateRange) {
            $query->whereDate('purchase_order_items.created_at', '>=', $this->startDateRange)
                  ->whereDate('purchase_order_items.created_at', '<=', $this->endDateRange);
        }

        // Apply delivery status filtering using database queries
        if ($this->selectedDeliveryStatus && $this->selectedDeliveryStatus !== 'All') {
            if ($this->selectedDeliveryStatus === 'pending') {
                // No receipts yet - use LEFT JOIN with NULL check
                $query->leftJoin('receipt_entry_inventories', 'purchase_order_items.id', '=', 'receipt_entry_inventories.purchase_order_item_id')
                      ->whereNull('receipt_entry_inventories.id')
                      ->select('purchase_order_items.*');
            } elseif ($this->selectedDeliveryStatus === 'completed') {
                // Fully delivered - received >= ordered
                $query->whereRaw('
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) >= purchase_order_items.quantity
                ');
            } elseif ($this->selectedDeliveryStatus === 'partial') {
                // Partially delivered - received > 0 but < ordered
                $query->whereRaw('
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) > 0
                    AND 
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) < purchase_order_items.quantity
                ');
            }
        }

        return $query->orderBy($this->sortBy, $this->sortDirection);
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'P.O #',
            'Supplier',
            'Item',
            'Ordered Qty',
            'Received Qty',
            'Undelivered Qty',
            'Date Created',
        ];
    }

    /**
     * @var \App\Models\PurchaseOrderItem $purchaseOrderItem
     *
     * @return array
     */
    public function map($purchaseOrderItem): array
    {
        $receivedQty = $purchaseOrderItem->receiptEntryInventories->sum('quantity');
        $undeliveredQty = $purchaseOrderItem->quantity - $receivedQty;

        // Safe access with null checks
        $purchaseOrderNo = $purchaseOrderItem->purchaseOrder ? $purchaseOrderItem->purchaseOrder->purchase_order_no : 'N/A';
        $supplierName = ($purchaseOrderItem->purchaseOrder && $purchaseOrderItem->purchaseOrder->supplier) 
                        ? $purchaseOrderItem->purchaseOrder->supplier->name 
                        : 'N/A';
        $itemName = $purchaseOrderItem->item ? $purchaseOrderItem->item->name : 'N/A';

        return [
            $purchaseOrderNo,
            $supplierName,
            $itemName,
            number_format($purchaseOrderItem->quantity ?? 0, 0),
            number_format($receivedQty, 0),
            number_format($undeliveredQty, 0),
            $purchaseOrderItem->created_at->format('M j, Y'),
        ];
    }

    /**
     * Apply styles to the worksheet
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the header row (row 6 since we start at A6)
            6 => ['font' => ['bold' => true]],
            
            // Right align the quantity columns (columns D, E, F - Ordered Qty, Received Qty, Undelivered Qty)
            'D' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'E' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'F' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
        ];
    }

    /**
     * Add business logo to the worksheet
     *
     * @return WorksheetDrawing
     */
    public function drawings()
    {
        $drawing = new WorksheetDrawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Business Logo');
        
        if (file_exists(public_path(env('BUSINESS_LOGO')))) {
            $drawing->setPath(public_path(env('BUSINESS_LOGO')));
        } else {
            $drawing->setPath(public_path('/images/logo/SD/CYSTEAM-official.png'));
        }
        
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1'); // Position at column A
        
        return $drawing;
    }

    /**
     * Set the starting cell for data
     *
     * @return string
     */
    public function startCell(): string
    {
        return 'A6'; // Start data at row 6 to leave space for title, logo, and date
    }

    /**
     * Register events for adding title and date
     *
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Get company name from company_details table
                $companyName = CompanyDetail::where('type', CompanyDetailType::NAME)->first();
                $companyTitle = $companyName ? $companyName->content : 'Company Name';
                
                // Add company title at the center (Row 1)
                $sheet->setCellValue('C1', $companyTitle);
                $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // Add current date to the right (G1)
                $sheet->setCellValue('G1', 'Date: ' . Carbon::now()->format('F j, Y'));
                $sheet->getStyle('G1')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                
                // Add report title on row 4
                $sheet->setCellValue('A4', 'Purchase Order Items Summary');
                $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->mergeCells('A4:G4'); // Merge cells for center alignment
            },
        ];
    }
}