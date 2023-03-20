<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static RELEASED()
 * @method static static PICKUP()
 * @method static static DELIVERY()
 */
final class ShippingType extends Enum
{
    const RELEASED  =   'Released';
    const PICKUP    =   'Pickup';
    const DELIVERY  =   'Delivery';
}
