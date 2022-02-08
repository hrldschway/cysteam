<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static COST()
 * @method static static PRICE()
 */
final class ItemHistoryType extends Enum
{
    const COST = 'cost';
    const PRICE = 'price';
}
