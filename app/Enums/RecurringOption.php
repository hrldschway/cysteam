<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FIRST_DAY()
 * @method static static HALF_MONTHLY()
 * @method static static LAST_DAY()
 */
final class RecurringOption extends Enum
{
    const FIRST_DAY     =   'First day of the month';
    const HALF_MONTHLY  =   '15th day of the month';
    const LAST_DAY      =   'Last day of the month';
}
