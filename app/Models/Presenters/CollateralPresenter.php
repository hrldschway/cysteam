<?php

namespace App\Models\Presenters;

use App\Enums\CollateralTypeEnum;

trait CollateralPresenter
{
    public function getIsOthersAttribute(): bool
    {
        return $this->collateral_type === CollateralTypeEnum::OTHERS;
    }
}
