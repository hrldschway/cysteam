<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FIFO()
 * @method static static LIFO()
 * @method static static WEIGHTED_AVERAGE()
 * @method static static SPECIFIC_IDENTIFICATION()
 */
final class CostingMethod extends Enum
{
    const FIFO = 'FIFO';
    const LIFO = 'LIFO';
    const WEIGHTED_AVERAGE = 'Weighted Average';
    const SPECIFIC_IDENTIFICATION = 'Specific Identification';
}
