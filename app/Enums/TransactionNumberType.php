<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DR()
 * @method static static SI()
 */
final class TransactionNumberType extends Enum
{
    const DR = 'DR';
    const SI = 'SI';
}
