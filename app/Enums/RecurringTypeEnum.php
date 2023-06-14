<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SCHEDULED()
 * @method static static FIXED()
 */
final class RecurringTypeEnum extends Enum
{
    const SCHEDULED     =   'Scheduled';
    const FIXED         =   'Fixed';
}
