<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static IN_PROGRESS()
 * @method static static COMPLETED()
 * @method static static CANCELED()
 */
final class PurchaseOrderState extends Enum
{
    const IN_PROGRESS = "In Progress";
    const COMPLETED   = 'Completed';
    const CANCELED    = 'Canceled';
}
