<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DAMAGE()
 * @method static static LOSS()
 * @method static static RETURN()
 * @method static static TRUCKING()
 */
final class StockAdjustmentTransaction extends Enum
{
    const DAMAGE =   "Damage";
    const LOSS =   "Loss";
    const RETURN = "Return";
    const TRUCKING = "Trucking";
}
