<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DELIVERY_RECEIPT()
 * @method static static SALES_INVOICE()
 */
final class ReceiptType extends Enum
{
    const DELIVERY_RECEIPT = 'Delivery Receipt';
    const SALES_INVOICE = 'Sales Invoice';
}
