<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH_IN()
 * @method static static CASH_OUT()
 */
final class CashflowType extends Enum
{
    const CASH_IN =   'Cash In';
    const CASH_OUT =   'Cash Out';
}
