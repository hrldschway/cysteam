<?php

namespace App\Exports\Items;

use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExportBeginningInventoryItems implements FromQuery, Responsable, ShouldAutoSize, WithCalculatedFormulas, WithColumnFormatting, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    public $brand, $category, $section, $itemType;
    private $fileName;

    public function __construct()
    {
        $this->fileName = $this->getFileName();
    }

    private function getFileName(): string
    {
        return 'Beginning Inventory Items.xlsx';
    }

    public function forBrand($brand = null)
    {
        $this->brand = $brand;
        return $this;
    }

    public function forCategory($category = null)
    {
        $this->category = $category;
        return $this;
    }

    public function forSection($section = null)
    {
        $this->section = $section;
        return $this;
    }

    public function forItemType($itemType = null)
    {
        $this->itemType = $itemType;
        return $this;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item',
            'Warehouse',
            'Section',
            'Item Code',
            'Box Code',
            'Package Code',
            'Unit Of Measurement',
            'Price',
            'Cost',
            'Quantity',
            'Costing Method',
            'Lot Number',
            'Expiration Date'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E:G' => NumberFormat::FORMAT_NUMBER,
            'I:K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            'C:H' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'I:K' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'L:N' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'A1:N1' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]
        ];
    }

    public function query()
    {
        return Item::select(
            'items.id',
            'items.name',
            'items.item_code',
            'items.box_code',
            'items.package_code',
            'items.unit_of_measurement',
            'items.price',
            'items.costing_method',
            'items.reorder_point'
        )->selectRaw('categories.name as category')
            ->selectRaw('sections.name as section')
            ->leftJoin('categories', 'categories.id', 'items.category_id')
            ->leftJoin('sections', 'sections.id', 'items.section_id')
            ->orderBy('items.name')
            ->when(Brand::where('id', $this->brand)->exists(), function ($query) {
                $query->where('items.brand_id', $this->brand);
            })->when(Category::where('id', $this->category)->exists(), function ($query) {
                $query->where('items.category_id', $this->category);
            })->when(Section::where('id', $this->section)->exists(), function ($query) {
                $query->where('items.section_id', $this->section);
            })->when(in_array($this->itemType, ItemType::getValues()), function ($query) {
                $query->where('items.item_type', $this->itemType);
            });
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->name,
            null,
            $item->section,
            $item->item_code,
            $item->box_code,
            $item->package_code,
            $item->unit_of_measurement,
            $item->price,
            null,
            null,
            $item->costing_method,
            null,
            null
        ];
    }
}
