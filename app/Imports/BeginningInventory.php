<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Section;
use App\Models\Warehouse;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class BeginningInventory extends DefaultValueBinder implements ToModel, WithCalculatedFormulas, WithHeadingRow, WithValidation
{
    use Importable, GeneralInventorable;

    private $date_format = 'Y-m-d';

    private $date_columns = ['expiration_at'];

    public function bindValue(Cell $cell, $value)
    {
        if (in_array($cell->getColumn(), $this->date_columns)) {
            $cell->setValueExplicit(Date::excelToDateTimeObject($value)
                ->format($this->date_format), DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }

    private function getCategory(array $row)
    {
        return Arr::get($row, 'category')
            ? Category::firstOrCreate(['name' => $row['category']]) : null;
    }

    private function getSection(array $row)
    {
        return Arr::get($row, 'section')
            ? Section::firstOrCreate(['name' => $row['section']]) : null;
    }

    private function getItem($category, $section, array $row)
    {
        $attributesToCheck = [
            'name' => $row['item'],
            'item_code' => $row['item_code'],
        ];

        $item = Item::firstOrNew($attributesToCheck);
        $item->category_id = object_get($category, 'id');
        $item->section_id = object_get($section, 'id');
        $item->name = $row['item'];
        $item->item_code = $row['item_code'];
        $item->box_code = $row['box_code'];
        $item->package_code = $row['package_code'];
        $item->price = $row['price'] ?? 0;
        $item->costing_method = $row['costing_method'] ?? CostingMethod::FIFO;
        $item->item_type = $row['item_type'] ?? ItemType::GOODS;
        $item->save();

        return $item;
    }

    private function getWarehouse(array $row)
    {
        return Arr::get($row, 'warehouse')
            ? Warehouse::firstOrCreate(['name' => $row['warehouse']]) : null;
    }

    private function getInventory(Item $item, $warehouse, array $row)
    {
        if (Arr::get($row, 'quantity')) {
            $attributes = [
                'item_id' => $item->id,
                'purchase_price' => $row['cost'] ?? 0,
                'quantity' => $row['quantity'] ?? 0,
                'state' => InventoryState::PUBLISHED,
                'lot_number' => $row['lot_number'] ?? null,
                'expiration_at' => $row['expiration_at'] ?? null,
            ];

            $inventory = Inventory::firstOrNew($attributes);
            $inventory->user_id = auth()->user()->id;
            $inventory->warehouse_id = object_get($warehouse, 'id', null);
            $inventory->state = InventoryState::PUBLISHED;
            $inventory->save();
            $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT());
            return $inventory;
        }
        return null;
    }

    public function model(array $row)
    {
        $category = $this->getCategory($row);
        $section = $this->getSection($row);
        $item = $this->getItem($category, $section, $row);
        $warehouse = $this->getWarehouse($row);
        $inventory = $this->getInventory($item, $warehouse, $row);
        return $inventory;
    }

    public function rules(): array
    {
        return [
            "*.id" => ['nullable'],
            "*.item" => ['required'],
            "*.warehouse" => ['nullable'],
            "*.section" => ['nullable'],
            "*.category" => ['nullable'],
            "*.item_code" => ['nullable'],
            "*.box_code" => ['nullable'],
            "*.package_code" => ['nullable'],
            "*.price" => ['required'],
            "*.cost" => ['nullable'],
            "*.quantity" => ['nullable'],
            "*.costing_method" => ['nullable', new EnumValue(CostingMethod::class)],
            "*.lot_number" => ['nullable'],
            "*.expiration_at" => ['nullable', 'integer'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            "expiration_at.integer" => 'The expiration date is invalid.',
        ];
    }
}
