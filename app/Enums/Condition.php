<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static EXCELLENT()
 * @method static static GOOD()
 * @method static static FAIR()
 * @method static static DAMAGED()
 */
final class Condition extends Enum
{
    const EXCELLENT = 'EXCELLENT';
    const GOOD  = 'GOOD';
    const FAIR  = 'FAIR';
    const DAMAGED  = 'DAMAGED';

}
