<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SEND_TO_SUPPLIER()
 * @method static static IN_PROGRESS()
 * @method static static COMPLETED()
 */
final class PurchaseOrderState extends Enum
{
    const SEND_TO_SUPPLIER = "Send To Supplier";
    const IN_PROGRESS      = "In Progress";
    const COMPLETED        = 'Completed';
}
