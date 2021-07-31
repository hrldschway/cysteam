<?php

namespace App\Http\Livewire\Items;

use App\Enums\CostingMethod;
use App\Enums\UnitOfMeasurement;
use Livewire\Component;

class Form extends Component
{
    public $itemId;

    public $category_id;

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

    public function updatedIsPromo($value)
    {
        $value ? $this->attachRelatedItems = true : null;
    }

    public function mount($itemId = null)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $costingMethods = $this->getCostingMethods();
        $unitOfMeasurements = $this->getUnitOfMeasurements();

        return view('livewire.items.form', compact(
            'costingMethods', 'unitOfMeasurements'
        ));
    }
}
