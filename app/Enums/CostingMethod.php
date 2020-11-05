<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FIFO()
 * @method static static LIFO()
 */
final class CostingMethod extends Enum
{
    const FIFO = 'FIFO';
    const LIFO = 'LIFO';
}
