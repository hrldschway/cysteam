<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static GOODS()
 * @method static static SERVICES()
 * @method static static CAPITAL_GOODS()
 */
final class VatType extends Enum
{
    const GOODS         =   'Goods';
    const SERVICES      =   'Services';
    const CAPITAL_GOODS =   'Capital Goods';
}
