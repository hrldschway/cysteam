<?php

namespace App\Exports;

use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
// use Maatwebsite\Excel\Concerns\WithChunkSize; // Not available in current version
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ItemsExport implements FromQuery, WithCalculatedFormulas, WithColumnFormatting, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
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

        // Use eager loading to avoid N+1 in map; constrain query with whereExists checks only when ids are valid integers
        return Item::query()
            ->with(['brand:id,name', 'category:id,name', 'section:id,name'])
            ->when(is_numeric($category) && Category::where('id', $category)->exists(), function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->when(is_numeric($brand) && Brand::where('id', $brand)->exists(), function ($query) use ($brand) {
                $query->where('brand_id', $brand);
            })
            ->when(is_numeric($section) && Section::where('id', $section)->exists(), function ($query) use ($section) {
                $query->where('section_id', $section);
            })
            ->when(in_array($selectedState, ItemType::getValues()), function ($query) use ($selectedState) {
                $query->where('item_type', $selectedState);
            })
            ->orderBy('name');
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
            $item->brand->name ?? '',
            $item->category->name ?? '',
            $item->section->name ?? '',
            $item->item_code,
            $item->box_code,
            $item->package_code,
            $item->unit_of_measurement,
            (float) ($item->price_with_tax ?? 0),
            (float) ($item->purchase_price ?? 0),
            $item->costing_method,
            (float) ($item->reorder_point ?? 0),
        ];
    }

}
