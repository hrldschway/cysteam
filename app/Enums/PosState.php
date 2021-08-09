<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static VALIDATION()
 * @method static static READY()
 * @method static static COMPLETED()
 */
final class PosState extends Enum
{
    const VALIDATION = 'Validation';
    const READY      = 'Ready';
    const COMPLETED  = 'Completed';
}
