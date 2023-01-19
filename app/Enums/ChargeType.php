<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PENALTY()
 * @method static static OTHERS()
 */
final class ChargeType extends Enum
{
    const PENALTY   =   'Penalty';
    const OTHERS    =   'Others';
}
