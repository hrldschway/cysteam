<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PENDING()
 * @method static static COMPLETED()
 */
final class PurchaseOrderState extends Enum
{
    const PENDING = "Pending";
    const COMPLETED = "Completed";
}
