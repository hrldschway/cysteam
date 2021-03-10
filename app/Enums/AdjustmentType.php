<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static BREAKAGES()
 * @method static static LOSSES()
 * @method static static OBSOLETE()
 */
final class AdjustmentType extends Enum
{
    const BREAKAGES = 'Breakages';
    const LOSSES =   'Losses';
    const OBSOLETE = 'Obsolete';
}
