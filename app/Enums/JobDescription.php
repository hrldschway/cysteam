<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DRIVER()
 * @method static static SALESMAN()
 * @method static static TRUCK_HELPER()
 */
final class JobDescription extends Enum
{
    const DRIVER =   'Driver';
    const SALESMAN =   'Salesman';
    const TRUCK_HELPER = 'Truck Helper';
}
