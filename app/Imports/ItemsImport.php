<?php

namespace App\Imports;

use App\Enums\UnitOfMeasurement;
use App\Enums\CostingMethod;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\Section;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ItemsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row)
    {
        $brand = Brand::where('name', $row['brand'])->first();
        $category = Category::where('name', $row['category_name'])->first();
        $section = Section::where('name', $row['section_name'])->first();
        
        if($brand) {
            $row['brand'] = $brand->id;
        } else {
            if ($row['brand']) {
                $brand = new Brand(['name' => $row['brand']]);
                $brand->save();
                $row['brand'] = $brand->id;
            }
        }
        
        if($category) {
            $row['category'] = $category->id;
        } else {
            if ($row['category_name']) {
                $category = new Category(['name' => $row['category_name']]);
                $category->save();
                $row['category'] = $category->id;
            }
        }
        
        if($section) {
            $row['section'] = $section->id;
        } else {
            if ($row['section_name']) {
                $section = new Section(['name' => $row['section_name']]);
                $section->save();
                $row['section'] = $section->id;
            }
        }

        if(array_key_exists('id', $row) && $row['id']) {
            $item = Item::find($row['id']);
        } elseif(array_key_exists('item', $row) && $row['item']) {
            $item = Item::where('name', $row['item'])->first();
        }

        if(isset($item)) {
            $item->category_id = $row['category'] ?? null;
            $item->section_id = $row['section'] ?? null;
            $item->name = $row['item'];
            $item->price = $row['selling_price'];
            $item->costing_method = $row['item_costing_method_fifolifo'];
            $item->reorder_point = $row['item_re_order_point'] ?? 0;
        } else {
            $item = new Item();
            $item->brand_id = $row['brand'] ?? null;
            $item->category_id = $row['category'] ?? null;
            $item->section_id = $row['section'] ?? null;
            $item->name = $row['item'];
            $item->item_code = $row['item_code_bar_code'];
            $item->box_code = $row['box_code'];
            $item->package_code = $row['package_code'];
            $item->price = $row['selling_price'];
            $item->costing_method = $row['item_costing_method_fifolifo'];
            $item->reorder_point = $row['item_re_order_point'] ?? 0;
            $item->unit_of_measurement = $row['unit_of_measurement'] ?? UnitOfMeasurement::PIECE();
        }

        return $item;
    }

    public function rules(): array
    {
        return [
            '*.item' => ['required'],
            '*.item_code_bar_code' => ['required'],
            '*.box_code' => ['required'],
            '*.package_code' => ['required'],
            '*.unit_of_measurement' => ['required'],
            '*.selling_price' => ['required'],
            '*.item_costing_method_fifolifo' => ['required', new EnumValue(CostingMethod::class)],
            '*.item_re_order_point' => ['nullable', 'numeric'],
            '*.category_name' => ['nullable'],
            '*.section_name' => ['nullable'],
            '*.brand' => ['nullable'],
        ];
    }
}
