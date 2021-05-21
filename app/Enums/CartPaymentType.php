<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH()
 * @method static static CHEQUE()
 * @method static static CREDIT()
 */
final class CartPaymentType extends Enum
{
    const CASH     = 'Cash';
    const CHEQUE     = 'Cheque';
    const CREDIT   = 'Credit';
}
