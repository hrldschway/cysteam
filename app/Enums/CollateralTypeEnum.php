<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LAND_TITLE()
 * @method static static ATM()
 * @method static static PDC()
 */
final class CollateralTypeEnum extends Enum
{
    const LAND_TITLE    =   'Land Title';
    const ATM      =   'ATM';
    const PDC      =   'PDC';
    const OTHERS   =   'Others';
}
