<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Models\Brand;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Warehouse;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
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

        if($item) {
            return $item->id;
        }

        return null;
    }
    
    public function getInventory($row)
    {
        if(array_key_exists('id', $row)) {
            return Inventory::findOrNew($row['id']);
        } else {
            return Inventory::findOrNew($row['item']);
        }
    }

    public function attachLot(Inventory $inventory, $row)
    {
        if($row['lot_number'] && $row['lot_expiration_date']) {
            $lot = Lot::firstOrCreate([
                'lot_number' => $row['lot_number'],
                'expiration_date' => $row['expiration_date'],
            ]);
        }
    }

    protected function checkInventoryExistence($inventory)
    {
        $inventoryExists = Inventory::where('id', $inventory->id)->exists();

        if($inventoryExists) {
            return null;
        }

        return $item;
    }

    public function model(array $row)
    {
        $inventory = $this->getInventory($row);
        $inventory->user_id        = auth()->user()->id;
        $inventory->item_id        = $this->getItem($row['item']);
        $inventory->warehouse_id   = $row['warehouse'];
        $inventory->purchase_price = $row['purchase_price'];
        $inventory->quantity       = $row['quantity'];
        $inventory->purchase_date  = $row['purchase_date'];
        $inventory->state          = InventoryState::PUBLISHED;
        $inventory->save();

        if($this->checkInventoryExistence($inventory)) {
            $this->attachLot($inventory, $row);
    
            $this->generateGeneralInventory($inventory);
        }

        return $this->checkInventoryExistence($inventory);
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.item' => ['required', function ($attribute, $value, $fail) {
                    $itemName = Str::beforeLast($value, ' (');
                    $itemDoesntExist = Item::whereName($itemName)->doesntExist();
                    if ($itemDoesntExist) {
                        $fail('The ' . $attribute . ' is invalid.');
                    }
                },
            ],
            '*.warehouse'       => ['nullable', 'exists:warehouses,id'],
            '*.purchase_price'  => ['nullable', 'numeric'],
            '*.quantity'        => ['nullable', 'numeric'],
            '*.purchase_date'   => ['nullable'],
            '*.lot_number'      => ['nullable'],
            '*.lot_expirate_date' => ['nullable'],
        ];
    }
}
