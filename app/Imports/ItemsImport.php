<?php

namespace App\Imports;

use App\Enums\UnitOfMeasurement;
use App\Enums\CostingMethod;
use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\Section;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ItemsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    private function getBrand($brand)
    {
        if($brand) {
            return Brand::firstOrCreate([
                'name' => $brand,
            ])->id;
        }

        return null;
    }

    private function getCategory($category)
    {
        if($category) {
            return Category::firstOrCreate([
                'name' => $category,
            ])->id;
        }

        return null;
    }

    private function getSection($section)
    {
        if($section) {
            return Section::firstOrCreate([
                'name' => $section,
            ])->id;
        }

        return null;
    }

    private function getUnitOfMeasurement($unitOfMeasurement)
    {
        $unitOfMeasurement = Str::UPPER($unitOfMeasurement);

        if(in_array($unitOfMeasurement, UnitOfMeasurement::getValues())) {
            return $unitOfMeasurement;
        } elseif(in_array($unitOfMeasurement, UnitOfMeasurement::getKeys())) {
            return UnitOfMeasurement::getValue($unitOfMeasurement);
        } else {
            return UnitOfMeasurement::PIECE;
        }
    }

    public function getItem($row)
    {
        if(array_key_exists('id', $row)) {
            return Item::findOrNew($row['id']);
        } else {
            return Item::findOrNew($row['item']);
        }
    }

    public function checkItemExistence($item)
    {
        $itemExists = Item::where('name', $item->name)->exists();

        if($itemExists) {
            return null;
        }

        return $item;
    }

    public function model(array $row)
    {
        $row['brand']    = $this->getBrand($row['brand']);
        $row['category'] = $this->getCategory($row['category']);
        $row['section']  = $this->getSection($row['section']);
        $row['unit_of_measurement'] = $this->getUnitOfMeasurement($row['unit_of_measurement']);

        $item = $this->getItem($row);        
        $item->brand_id = $row['brand'];
        $item->category_id = $row['category'];
        $item->section_id = $row['section'];
        $item->name = $row['item'];
        $item->item_code = $row['item_code'];
        $item->box_code = $row['box_code'];
        $item->package_code = $row['package_code'];
        $item->unit_of_measurement = $row['unit_of_measurement'];
        $item->price = $row['price'];
        $item->costing_method = $row['costing_method'];
        $item->item_type = $row['item_type'];
        $item->reorder_point = $row['reorder_point'];

        return $this->checkItemExistence($item);
    }

    public function rules(): array
    {
        return [
            '*.item' => ['required'],
            '*.brand' => ['nullable'],
            '*.category_name' => ['nullable'],
            '*.section_name' => ['nullable'],
            '*.item_code' => ['nullable'],
            '*.box_code' => ['nullable'],
            '*.package_code' => ['nullable'],
            '*.unit_of_measurement' => ['nullable'],
            '*.price' => ['required'],
            '*.costing_method' => ['required', new EnumValue(CostingMethod::class)],
            '*.item_type' => ['required', new EnumValue(ItemType::class)],
            '*.reorder_point' => ['nullable', 'numeric'],
        ];
    }
}
