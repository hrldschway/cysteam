<?php

namespace App\Exports;

use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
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

class ItemsExport implements FromQuery, Responsable, WithCalculatedFormulas, WithColumnFormatting, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    use Exportable;

    private Request $request;
    private $brand;
    private $section;
    private $category;
    private $selectedState;
    private string $fileName;

    public function __construct(Request $request, $brand = 'All', $section = 'All', $category = 'All', $selectedState = 'All')
    {
        $this->request = $request;
        $this->brand = $brand;
        $this->section = $section;
        $this->category = $category;
        $this->selectedState = $selectedState;
        $this->fileName = $this->getFileName();
    }

    private function getFileName(): string
    {
        return 'Items exported on ' . Carbon::today()->format('F j, Y') . '.xlsx';
    }

    public function columnFormats(): array
    {
        return [
            'F:H' => NumberFormat::FORMAT_NUMBER,
            'J:K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            'A1:M1' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'C:I' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'L' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]
        ];
    }

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        $brand = $this->request->brand;
        $category = $this->request->category;
        $section = $this->request->section;
        $selectedState = $this->request->selectedState;

        return Item::when(Category::where('id', $category)->exists(), function ($query) use ($category) {
            $query->where('category_id', $category);
        })->when(Brand::where('id', $brand)->exists(), function ($query) use ($brand) {
            $query->where('brand_id', $brand);
        })->when(Section::where('id', $section)->exists(), function ($query) use ($section) {
            $query->where('section_id', $section);
        })->when(in_array($selectedState, ItemType::getValues()), function ($query) use ($selectedState) {
            $query->where('item_type', $selectedState);
        })->orderBy('name');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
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
            'Costing Method',
            'Reorder Point',
        ];
    }

    /**
     * @var \App\Models\Item $item
     *
     * @return array
     */
    public function map($item): array
    {
        return [
            $item->id,
            $item->name,
            Brand::select('name')->where('id', $item->brand_id)->pluck('name')->first(),
            Category::select('name')->where('id', $item->category_id)->pluck('name')->first(),
            Section::select('name')->where('id', $item->section_id)->pluck('name')->first(),
            $item->item_code,
            $item->box_code,
            $item->package_code,
            $item->unit_of_measurement,
            (string) $item->price_with_tax ?? 0,
            (string) $item->purchase_price ?? 0,
            $item->costing_method,
            (string) $item->reorder_point ?? 0,
        ];
    }
}
