<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static APPROVED()
 * @method static static CANCELLED()
 */
final class PurchaseOrderState extends Enum
{
    const APPROVED    = "Approved";
    const CANCELLED   = "Cancelled";
}
