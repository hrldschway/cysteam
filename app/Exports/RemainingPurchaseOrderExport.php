<?php

namespace App\Exports;

use App\Models\PurchaseOrder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RemainingPurchaseOrderExport implements FromCollection, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles, ShouldAutoSize, ShouldQueue
{
  use Exportable;

  public PurchaseOrder $purchaseOrder;

  public function forPurchaseOrder(PurchaseOrder $purchaseOrder)
  {
    $this->purchaseOrder = $purchaseOrder;
    return $this;
  }

  public function getRemainingPurchaseOrderItems()
  {
    $rowData = collect();
    $rowData->push($this->headings());

    $purchaseOrderItems = DB::table('purchase_order_items')
      ->selectRaw('items.name as item')
      ->selectRaw('CAST(purchase_order_items.original_quantity AS FLOAT) as ordered_quantity')
      ->selectRaw('CAST(receipt_entries.received_quantity AS FLOAT) as received_quantity')
      ->selectRaw('CAST(IFNULL(SUM(receipt_entry_inventories.quantity), 0) AS FLOAT) as inventory_quantity')
      ->selectRaw('CAST((receipt_entries.received_quantity - IFNULL(SUM(receipt_entry_inventories.quantity), 0)) AS FLOAT) as remaining_quantity')
      ->join('receipt_entries', 'receipt_entries.purchase_order_item_id', 'purchase_order_items.id')
      ->join('items', 'items.id', 'purchase_order_items.item_id')
      ->leftJoin('receipt_entry_inventories', 'receipt_entry_inventories.receipt_entry_id', 'receipt_entries.id')
      ->where('purchase_order_items.purchase_order_id', $this->purchaseOrder->id)
      ->groupBy('receipt_entries.id')
      ->get();

    $purchaseOrderItems->each(function ($item, $key) use ($rowData) {
      $rowData->push([
        'item' => $item->item,
        'ordered_quantity' => $item->ordered_quantity,
        'received_quantity' => $item->received_quantity,
        'inventory_quantity' => $item->inventory_quantity,
        'remaining_quantity' => $item->remaining_quantity
      ]);
    });

    return $rowData;
  }

  public function headings(): array
  {
    return [
      'item' => 'Item',
      'ordered_quantity' => 'Ordered Quantity',
      'received_quantity' => 'Received Quantity',
      'inventory_quantity' => 'Inventory Quantity',
      'remaining_quantity' => 'Remaining Quantity'
    ];
  }

  public function columnFormats(): array
  {
    return [
      'B:E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
    ];
  }

  public function styles(Worksheet $sheet)
  {
    $sheet->mergeCells('A1:E1')->setCellValue('A1', 'REMAINING PURCHASE ORDER ITEMS');

    return [
      'A:E' => [
        'font' => ['size' => 10, 'name' => 'Cambria'],
        'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]
      ],
      'B:E' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
      'A1:E1' => [
        'font' => ['size' => 14],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFEEECE1']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
      ],
      'A3:E3' => [
        'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF3C5291']],
        'font' => ['color' => ['argb' => Color::COLOR_WHITE], 'size' => '12', 'bold' => 'true'],
        'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]
      ],
    ];
  }

  public function startCell(): string
  {
    return 'A3';
  }

  /**
   * @return \Illuminate\Support\Collection
   */
  public function collection()
  {
    $purchaseOrderItems = $this->getRemainingPurchaseOrderItems();
    return $purchaseOrderItems;
  }
}
