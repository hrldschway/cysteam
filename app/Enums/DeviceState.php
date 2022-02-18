<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ACTIVE()
 * @method static static INACTIVE()
 */
final class DeviceState extends Enum
{
    const ACTIVE = 'Active';
    const INACTIVE = 'Inactive';
}
