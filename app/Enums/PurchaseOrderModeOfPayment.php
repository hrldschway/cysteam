<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH()
 * @method static static CHECK()
 */
final class PurchaseOrderModeOfPayment extends Enum
{
    const CASH = 'Cash';
    const CHECK = 'Check';
}
