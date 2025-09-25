<?php

namespace App\Exports;

use App\Enums\ItemType;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ItemsExport implements FromQuery, WithCalculatedFormulas, WithColumnFormatting, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
  use Exportable;

  private Request $request;
  private string $brand;
  private string $section;
  private string $category;
  private string $selectedType;

  public function __construct(Request $request, $brand = 'All', $section = 'All', $category = 'All', $selectedType = 'All')
  {
    $this->request = $request;
    $this->brand = $brand;
    $this->section = $section;
    $this->category = $category;
    $this->selectedType = $selectedType;
  }

  public function title(): string
  {
    return 'Items';
  }

  public function columnFormats(): array
  {
    return [
      'F:H' => NumberFormat::FORMAT_NUMBER,
      'J:K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
      'L'   => NumberFormat::FORMAT_NUMBER,
      'M'   => NumberFormat::FORMAT_DATE_DATETIME,
      'N'   => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
    ];
  }

  public function styles(Worksheet $sheet): array
  {
    $sheet->freezePaneByColumnAndRow(1, 2);

    return [
      1       => ['font' => ['bold' => true]], // bold headings
      'A1:P1' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
      'C:I'   => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
      'L:P'   => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
    ];
  }

  public function query()
  {
    $brand = $this->request->brand;
    $category = $this->request->category;
    $section = $this->request->section;
    $selectedType = $this->request->selectedType;

    $usageSub = DB::table('cart_items')
      ->selectRaw('item_id, COUNT(*) as uses_count, SUM(quantity) as total_quantity_used, MAX(created_at) as last_used_at')
      ->groupBy('item_id');

    return Item::query()
      ->leftJoinSub($usageSub, 'usage_stats', function ($join) {
        $join->on('usage_stats.item_id', '=', 'items.id');
      })
      ->select('items.*')
      ->addSelect([
        DB::raw('COALESCE(usage_stats.uses_count, 0) as uses_count'),
        DB::raw('COALESCE(usage_stats.total_quantity_used, 0) as total_quantity_used'),
        DB::raw('usage_stats.last_used_at as last_used_at'),
      ])
      ->with(['brand:id,name', 'category:id,name', 'section:id,name'])
      ->when(is_numeric($category), fn($q) => $q->where('category_id', $category))
      ->when(is_numeric($brand), fn($q) => $q->where('brand_id', $brand))
      ->when(is_numeric($section), fn($q) => $q->where('section_id', $section))
      ->when(in_array($selectedType, ItemType::getValues()), fn($q) => $q->where('item_type', $selectedType))
      ->orderBy('name');
  }

  public function headings(): array
  {
    return [
      'ID',
      'Item',
      'Brand',
      'Category',
      'Section',
      'Item Code',
      'Box Code',
      'Package Code',
      'Unit Of Measurement',
      'Price',
      'Cost',
      'Usage Count',
      'Last Transaction',
      'Total Quantity Transacted',
      'Costing Method',
      'Reorder Point',
    ];
  }

  public function map($item): array
  {
    return [
      $item->id,
      $item->name,
      $item->brand->name ?? '',
      $item->category->name ?? '',
      $item->section->name ?? '',
      $item->item_code,
      $item->box_code,
      $item->package_code,
      $item->unit_of_measurement,
      (float) ($item->price_with_tax ?? 0),
      (float) ($item->purchase_price ?? 0),
      (int) ($item->uses_count ?? 0),
      $item->last_used_at
        ? Carbon::parse($item->last_used_at)->format('F j, Y H:i:s A')
        : '',
      (float) ($item->total_quantity_used ?? 0),
      $item->costing_method,
      (float) ($item->reorder_point ?? 0),
    ];
  }
}
