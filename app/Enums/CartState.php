<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DRAFT()
 * @method static static TRUCKING()
 * @method static static COMPLETED()
 */
final class CartState extends Enum
{
    const DRAFT     = "Draft";
    const TRUCKING  = "Trucking";
    const COMPLETED = "Completed";
}
