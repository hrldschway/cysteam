<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CLAIMS()
 * @method static static EXPENSES()
 * @method static static CWT()
 * @method static static OTHERS()
 */
final class DeductionType extends Enum
{
    const CLAIMS   = 'Claims';
    const EXPENSES = 'Expenses';
    const CWT   = 'CWT';
    const OTHERS   = 'Others';
}
