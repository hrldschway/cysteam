<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD_TO_INVENTORY()
 * @method static static REFUND()
 * @method static static COMPLETED()
 */
final class CartItemState extends Enum
{
    const REFUND    = "Refund";
    const ADD_TO_INVENTORY  = "Add to inventory";
    const COMPLETED    = "Completed";
}
