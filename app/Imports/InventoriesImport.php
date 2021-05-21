<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Enums\TradeType;
use App\Models\Brand;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Warehouse;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class InventoriesImport implements  ToModel, WithHeadingRow, WithValidation
{
    use Importable, GeneralInventorable;

    public function model(array $row)
    {
        $item = Item::whereName($row['item'])->first();

        $inventory                 = new Inventory();
        $inventory->user_id        = auth()->user()->id;
        $inventory->item_id        = $item->id;
        $inventory->purchase_price = $row['purchase_price'];
        $inventory->quantity       = $row['quantity'];
        $inventory->purchase_date  = $row['purchase_date'];
        $inventory->save();

        $this->generateGeneralInventory($inventory);

        return $inventory;
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.item' => ['required', 'exists:items,name'],
            '*.purchase_price' => ['required'],
            '*.quantity' => ['required'],
            '*.purchase_date' => ['nullable'],
        ];
    }
}
