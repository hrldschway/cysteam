<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\Category;
use App\Models\Section;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ItemsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
     * Instantiate the Item model with the current row or excel file.
     *
     * @param  array  $row
     * @return \App\Models\Item  $item
     */
    public function model(array $row)
    {
        $category = Category::where('name', $row['category_name'])->first();
        $section = Section::where('name', $row['section_name'])->first();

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
            $item->category_id = $row['category'] ?? null;
            $item->section_id = $row['section'] ?? null;
            $item->name = $row['item'];
            $item->price = $row['selling_price'];
            $item->costing_method = $row['item_costing_method_fifolifo'];
            $item->reorder_point = $row['item_re_order_point'] ?? 0;
        }

        $item->save();

        
        if(array_key_exists('id', $row) && $row['id']) {
            $inventory = Inventory::find($row['id']);
        }

        if(!isset($inventory)) {
            $inventory = new Inventory();
        }

        $inventory->item_id = $item->id;
        $inventory->user_id = auth()->user()->id;
        $inventory->warehouse_id = $row['warehouse'] ?? null;
        $inventory->purchase_price = $row['cost'];
        $inventory->quantity = $row['quantity'];
        // $inventory->trade_type = TradeType::RETAIL();
        $inventory->purchase_date = $row['purchase_date'] ?? null;
        $inventory->save();

        return $item;
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.item' => ['bail', 'required'],
            '*.selling_price' => ['bail', 'required'],
            '*.item_costing_method_fifolifo' => ['bail', 'required', new EnumValue(CostingMethod::class)],
            '*.item_re_order_point' => ['bail', 'nullable', 'numeric'],
            '*.category_name' => ['bail', 'nullable'],
            '*.section_name' => ['bail', 'nullable'],
            '*.cost' => ['bail', 'required'],
            '*.quantity' => ['bail', 'required']
        ];
    }
}
