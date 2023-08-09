<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FLAT_RATE()
 * @method static static DIMINISHING_BALANCE()
 */
final class LoanInterestMethod extends Enum
{
    const FLAT_RATE    			=   'Flat Rate';
    const DIMINISHING_BALANCE   =   'Diminishing Balance';
}
