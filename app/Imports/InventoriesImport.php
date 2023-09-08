<?php

namespace App\Imports;

use App\Enums\GeneralInventoryType;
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

class InventoriesImport implements ToModel, WithHeadingRow, WithValidation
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
            'lot_number' => $row['lot_number'],
            'expiration_at' => $row['expiration_at']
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

    public function model(array $row)
    {
        $inventory = $this->getInventory($row);
        $inventory->save();
        $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT());

        return $inventory;
    }

    public function rules(): array
    {
        return [
            '*.item' => [
                'required', function ($attribute, $value, $fail) {
                    $itemName = Str::beforeLast($value, ' (');
                    $itemDoesntExist = Item::whereName($itemName)->doesntExist();
                    if ($itemDoesntExist) {
                        $fail('The ' . $attribute . ' does not exists. Create the item first.');
                    }
                },
            ],
            '*.warehouse'       => ['nullable'],
            '*.purchase_price'  => ['nullable', 'numeric'],
            '*.quantity'        => ['nullable', 'numeric'],
            '*.purchase_date'   => ['nullable'],
            '*.lot_number'      => ['nullable'],
            '*.expiration_at' => ['nullable', 'integer'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            "expiration_at.integer" => 'Invalid expiration date.',
        ];
    }
}
