<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DAMAGED()
 * @method static static REFUND()
 * @method static static TRUCKING()
 * @method static static DELIVERED()
 */
final class CartItemState extends Enum
{
    const DAMAGED    = "Damaged";
    const REFUND    = "Refund";
    const TRUCKING  = "Trucking";
    const COMPLETED  = "Completed";
}
