<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static COST()
 * @method static static PRICE()
 * @method static static SUPPLIER()
 */
final class ItemHistoryType extends Enum
{
    const COST = 'cost';
    const PRICE = 'price';
    const SUPPLIER = 'supplier';
}
