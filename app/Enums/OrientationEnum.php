<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PORTRAIT()
 * @method static static LANDSCAPE()
 */
final class OrientationEnum extends Enum
{
    const PORTRAIT      =   'Portrait';
    const LANDSCAPE     =   'Landscape';
}
