<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Section;
use App\Models\Warehouse;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class BeginningInventory extends DefaultValueBinder implements ToModel, WithHeadingRow, WithValidation
{
    use Importable, GeneralInventorable;

    private $date_format = 'Y-m-d';

    private $date_columns = ['lot_expiration_date'];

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
        return $row['category'] ? Category::firstOrCreate(['name' => $row['category']]) : null;
    }

    private function getSection(array $row)
    {
        return $row['section'] ? Section::firstOrCreate(['name' => $row['section']]) : null;
    }

    private function getItem($category, $section, array $row)
    {
        $item = new Item();
        $attributes = [
            'category_id' => object_get($category, 'id', null), 
            'section_id' => object_get($section, 'id', null),
        ];
        foreach($row as $key => $value) {
            if(!in_array($key, array_merge(['id', 'item'], $item->getFillable()))) {
                continue;
            }
            $value ? ($attributes[$key == 'item' ? 'name' : $key] = $value) : null;
        }
        return Item::firstOrCreate($attributes);
    }

    private function getWarehouse(array $row)
    {
        return $row['warehouse'] ? Warehouse::firstOrCreate(['name' => $row['warehouse']]) : null;
    }

    private function getLot(array $row)
    {
        return ($row['lot_number'] && $row['lot_expiration_date']) && is_int($row['lot_expiration_date'])
            ? Lot::firstOrCreate([
                'lot_number' => $row['lot_number'],
                'expiration_date' => Date::excelToDateTimeObject($row['lot_expiration_date']),
            ]) : null;
    }

    private function getInventory(Item $item, $lot, $warehouse, array $row)
    {
        $attributes = [
            'item_id' => $item->id,
            'user_id' => auth()->user()->id,
            'warehouse_id' => object_get($warehouse, 'id', null),
            'purchase_price' => $row['purchase_price'] ?? 0,
            'quantity' => $row['quantity'] ?? 0,
            'state' => InventoryState::PUBLISHED,
        ];

        $inventory = Inventory::firstOrNew($attributes);
        $inventory->item_id = $item->id;
        $inventory->user_id = auth()->user()->id;
        $inventory->warehouse_id = object_get($warehouse, 'id', null);
        $inventory->purchase_price = $row['purchase_price'] ?? 0;
        $inventory->quantity = $row['quantity'] ?? 0;
        $inventory->state = InventoryState::PUBLISHED;
        $inventory->save();

        $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT);

        $lot && $inventory->lots()->where('lots.id', $lot->id)->doesntExist() 
            ? $inventory->lots()->attach($lot->id) : null;

        $this->currentIteration = $inventory->id;

        return $inventory;
    }

    public function model(array $row)
    {
        $category = $this->getCategory($row);
        $section = $this->getSection($row);
        $item = $this->getItem($category, $section, $row);
        $lot = $this->getLot($row);
        $warehouse = $this->getWarehouse($row);
        $inventory = $this->getInventory($item, $lot, $warehouse, $row);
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
            "*.lot_expiration_date" => ['nullable', 'integer'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            "lot_expiration_date.integer" => 'The lot expiration date is invalid.',
        ];
    }
}
