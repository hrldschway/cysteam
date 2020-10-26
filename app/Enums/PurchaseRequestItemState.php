<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CANCELLED()
 * @method static static ACCEPTED()
 * @method static static PENDING()
 */
final class PurchaseRequestItemState extends Enum
{
    const CANCELLED = 'Cancelled';
    const ACCEPTED = 'Accepted';
    const PENDING = 'Pending';
}
