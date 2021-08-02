<?php

namespace App\Http\Livewire\Items;

use App\Enums\CostingMethod;
use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Models\Item;
use Livewire\Component;

class Form extends Component
{
    public $itemId;

    public $costing_method;

    public $brand_id;

    public $category_id;

    public $section_id;

    public $is_promo = false;

    public $attachRelatedItems = false;

    private function getCostingMethods()
    {
        return CostingMethod::getValues();
    }

    public function getUnitOfMeasurements()
    {
        return UnitOfMeasurement::getValues();
    }

    public function getItemTypes()
    {
        return ItemType::getValues();
    }

    public function updatedIsPromo($value)
    {
        $value ? $this->attachRelatedItems = true : null;
    }

    public function mount($itemId = null)
    {
        $item = Item::find($itemId);

        $this->itemId = $itemId;
        $this->costing_method = CostingMethod::getValue('FIFO');
        $this->brand_id = object_get($item, 'brand_id', request()->brandId);
        $this->category_id = object_get($item, 'category_id', request()->categoryId);
        $this->section_id = object_get($item, 'section_id', request()->sectionId);
    }

    public function render()
    {
        $costingMethods = $this->getCostingMethods();
        $unitOfMeasurements = $this->getUnitOfMeasurements();
        $itemTypes = $this->getItemTypes();

        return view('livewire.items.form', compact(
            'costingMethods', 'unitOfMeasurements', 'itemTypes'
        ));
    }
}
