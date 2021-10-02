<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SALES()
 * @method static static ITEM()
 * @method static static OptionThree()
 */
final class DiscountType extends Enum
{
    const SALES =   'Sales';
    const ITEM =   'Item';
}