<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LOW_STOCK()
 * @method static static EXPIRATION()
 */
final class NotificationType extends Enum
{
    const LOW_STOCK = 'Low Stock';
    const EXPIRATION = 'Expiration';
}
