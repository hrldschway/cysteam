<?php

namespace App\Models\Presenters;

use App\Helpers\AttributeAccessorHelper;

trait InventoryCountDiscrepancyPresenter
{
    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessorHelper::getPieceQuantity($this->sizes, $this);
    }
}
