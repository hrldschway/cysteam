<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static EXPENSE()
 * @method static static PAYABLE()
 */
final class ChartOfAccountModule extends Enum
{
    const EXPENSE =   'Expense';
    const PAYABLE =   'Payable';
}
