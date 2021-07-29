<?php

namespace App\Imports;

use App\Enums\InventoryState;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Warehouse;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class InventoriesImport implements  ToModel, WithHeadingRow, WithValidation
{
    use Importable, GeneralInventorable;

    private function getItem($itemName)
    {
        $itemName = Str::beforeLast($itemName, ' (');
        $item = Item::whereName($itemName)->first();

        return $item;
    }
    
    public function getInventory($row)
    {
        $warehouse = $this->getWarehouse($row['warehouse']);

        $attributesToCheck = [
            'item_id' => $this->getItem($row['item'])->id,
            'purchase_price' => $row['purchase_price'],
            'quantity' => $row['quantity'],
        ];
        
        array_key_exists('id', $row) 
            ? $attributesToCheck = array_merge($attributesToCheck, ['id' => $row['id']]) 
            : null;

        $inventory = Inventory::firstOrNew($attributesToCheck);
        $inventory->user_id        = auth()->user()->id;
        $inventory->warehouse_id   = object_get($warehouse, 'id', null);
        $inventory->purchase_date  = $row['purchase_date'];
        $inventory->state          = InventoryState::PUBLISHED;

        return $inventory;
    }

    public function getWarehouse($warehouseName)
    {
        return $warehouseName ? Warehouse::firstOrCreate(['name' => $warehouseName]) : null;
    }

    public function attachLot(Inventory $inventory, $row)
    {
        if($row['lot_number'] && $row['lot_expiration_date']) {
            $lot = Lot::firstOrCreate([
                'lot_number' => $row['lot_number'],
                'expiration_date' => Date::excelToDateTimeObject($row['lot_expiration_date']),
            ]);

            if($inventory->lots()->where('lots.id', $lot->id)->doesntExist()) {
                $inventory->lots()->attach($lot);
            }
        }
    }

    public function model(array $row)
    {
        $inventory = $this->getInventory($row);
        $inventory->save();
        $this->attachLot($inventory, $row);
        $this->generateGeneralInventory($inventory);

        return $inventory;
    }

    public function rules(): array
    {
        return [
            '*.item' => ['required', function ($attribute, $value, $fail) {
                    $itemName = Str::beforeLast($value, ' (');
                    $itemDoesntExist = Item::whereName($itemName)->doesntExist();
                    if ($itemDoesntExist) {
                        $fail('The ' . $attribute . ' does not exists. Create the item first.');
                    }
                },
            ],
            '*.warehouse'       => ['nullable', 'exists:warehouses,name'],
            '*.purchase_price'  => ['nullable', 'numeric'],
            '*.quantity'        => ['nullable', 'numeric'],
            '*.purchase_date'   => ['nullable'],
            '*.lot_number'      => ['nullable'],
            '*.lot_expirate_date' => ['nullable', 'integer'],
        ];
    }
    
    public function customValidationMessages()
    {
        return [
            "lot_expiration_date.integer" => 'Invalid lot expiration date.',
        ];
    }
}
