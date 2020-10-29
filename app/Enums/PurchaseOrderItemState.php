<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static IN_PROGRESS()
 * @method static static PENDING()
 * @method static static COMPLETED()
 */
final class PurchaseOrderItemState extends Enum
{
    const IN_PROGRESS = 'In Progress';
    const PENDING = 'Pending';
    const COMPLETED = 'Completed';
}
