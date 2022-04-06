<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CREDIT()
 * @method static static DEBIT()
 */
final class PayslipAdjustmentType extends Enum
{
    const CREDIT = 'Credit';
    const DEBIT = 'Debit';
}
