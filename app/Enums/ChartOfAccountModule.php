<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static EXPENSE()
 * @method static static PURCHASE_ORDER()
 */
final class ChartOfAccountModule extends Enum
{
    const EXPENSE =   'Expense';
    const PURCHASE_ORDER =   'Purchase Order';
}
