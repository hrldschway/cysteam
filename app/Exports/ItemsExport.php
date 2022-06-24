<?php

namespace App\Exports;

use App\Models\Item;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    private $brand;

    private $section;

    private $category;

    private $selectedState;

    public function __construct(Request $request, $brand = 'All', $section = 'All', $category = 'All', $selectedState = 'All')
    {
        $this->request = $request;
        $this->brand = $brand;
        $this->section = $section;
        $this->category = $category;
        $this->selectedState = $selectedState;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'items.xlsx';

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
        
        return Item::when($category != 'All', function($query) use($category) {
                $query->where('category_id', $category);
            })->when($brand != 'All', function($query) use($brand) {
                $query->where('brand_id', $brand);
            })->when($section != 'All', function($query) use($section) {
                $query->where('section_id', $section);
            })->when($selectedState != 'All', function ($query) use($selectedState) {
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
            $item->brand ? $item->brand->name : null,
            $item->category ? $item->category->name : null,
            $item->section ? $item->section->name : null,
            $item->item_code,
            $item->box_code,
            $item->package_code,
            $item->unit_of_measurement,
            $item->price_with_tax ? $item->price_with_tax : '0',
            $item->purchase_price ? $item->purchase_price : '0', 
            $item->costing_method,
            $item->reorder_point ? $item->reorder_point : '0',
        ];
    }
}
