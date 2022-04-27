<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static SUBRACT()
 */
final class CashAdvanceTransactionType extends Enum
{
    const ADD        = 'Add';
    const SUBRACT    = 'Subtract';
}
