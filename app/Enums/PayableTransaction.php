<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PREPAYMENT()
 * @method static static INVOICE_PAYMENT()
 */
final class PayableTransaction extends Enum
{
    const PREPAYMENT = 'Prepayment';
    const INVOICE_PAYMENT = 'Invoice Payment';
}
