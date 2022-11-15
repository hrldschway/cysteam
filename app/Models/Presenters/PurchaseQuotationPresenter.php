<?php

namespace App\Models\Presenters;

trait PurchaseQuotationPresenter
{
    public function getPurchaseQuotationItemsCountAttribute()
    {
        return $this->purchaseQuotationItems()->selectRaw('COUNT(1) AS item_count')
            ->pluck('item_count')->first();
    }
}
