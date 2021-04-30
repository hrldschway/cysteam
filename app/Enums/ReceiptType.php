<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DELIVERY()
 * @method static static SALES_INVOICE()
 */
final class ReceiptType extends Enum
{
    const DELIVERY = 'Delivery';
    const SALES_INVOICE = 'Sales Invoice';
}
