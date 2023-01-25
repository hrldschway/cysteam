<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PENALTY()
 * @method static static CHARGES()
 */
final class ChargeType extends Enum
{
    const PENALTY   =   'Penalty';
    const CHARGES    =   'Charges';
}
