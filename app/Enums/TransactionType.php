<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FOR_CHARGING()
 * @method static static WAIVED()
 */
final class TransactionType extends Enum
{
    const FOR_CHARGING = 'For Charging';
    const WAIVED = 'Waived';
}
