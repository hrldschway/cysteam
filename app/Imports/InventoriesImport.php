<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Enums\TradeType;
use App\Models\Brand;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Warehouse;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class InventoriesImport implements  ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row)
    {
        $item = Item::where('name', $row['item_id'])->first();
        $brand = Brand::where('name', $row['brand_name'])->first();
        $warehouse = Warehouse::where('name', $row['warehouse_name'])->first();
        $lot = Lot::where('lot_number', $row['lot_number'])->first();
        
        $row['item'] = $item->id;
        $row['purchase_date'] = Date::excelToDateTimeObject($row['purchase_date']);
        $row['lot_expiration'] = Date::excelToDateTimeObject($row['lot_expiration']);

        if($brand) {
            $row['brand'] = $brand->id;
        } else {
            $brand = new Brand(['name' => $row['brand_name']]);
            $brand->save();
            $item->brand()->associate($brand);
            $row['brand'] = $brand->id;
        }

        if($warehouse) {
            $row['warehouse'] = $warehouse->id;
        } else {
            $warehouse = new Warehouse();
            if($row['warehouse_name']) {
                $warehouse->name = $row['warehouse_name'];
            } else {
                $warehouse->name = 'Default';
            }
            $warehouse->save();
            $row['warehouse'] = $warehouse->id;
        }

        if($lot) {
            $row['lot'] = $lot->id;
        } else {
            if($row['lot_number'] && $row['lot_expiration']) {
                $lot = new Lot();
                $lot->lot_number = $row['lot_number'];
                $lot->expiration_date = $row['lot_expiration'];
                $lot->save();
            }
        }

        if(array_key_exists('id', $row) && $row['id']) {
            $inventory = Inventory::find($row['id']);
        }

        if(!isset($inventory)) {
            $inventory = new Inventory();
        }

        $inventory->item_id = $row['item'];
        $inventory->user_id = auth()->user()->id;
        $inventory->warehouse_id = $row['warehouse'];
        $inventory->purchase_price = $row['cost'];
        $inventory->quantity = $row['quantity'];
        $inventory->trade_type = TradeType::RETAIL();
        $inventory->purchase_date = $row['purchase_date'];
        $inventory->save();

        if($lot) {
            $inventory->lots()->attach($lot);
        }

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
            '*.item_id' => ['bail', 'required', 'exists:items,name'],
            '*.brand_name' => ['bail', 'required'],
            '*.cost' => ['bail', 'required', 'numeric'],
            '*.quantity' => ['bail', 'required', 'numeric'],
            '*.warehouse_name' => ['bail', 'nullable'],
            '*.purchase_date' => ['bail', 'required'],
            '*.lot_number' => ['bail', 'nullable'],
            '*.lot_expiration' => ['bail', 'nullable'],
        ];
    }
}
