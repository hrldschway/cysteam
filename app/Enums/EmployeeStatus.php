<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ACTIVE()
 * @method static static INACTIVE()
 * @method static static SUSPENDED()
 */
final class EmployeeStatus extends Enum
{
    const ACTIVE =   'Active';
    const INACTIVE =   'Inactive';
    const SUSPENDED = 'Suspended';
}
