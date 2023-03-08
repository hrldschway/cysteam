<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD_TO_INVENTORY()
 * @method static static BAD_ORDER()
 * @method static static REFUND()
 * @method static static VOID()
 * @method static static COMPLETED()
 */
final class CartItemState extends Enum
{
    const REFUND    = "Refund";
    const BAD_ORDER = "Bad Order";
    const ADD_TO_INVENTORY  = "Add to inventory";
    const VOID    = "Void";
    const COMPLETED    = "Completed";
}
