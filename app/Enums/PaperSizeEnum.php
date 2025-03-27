<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LETTER()
 * @method static static LEGAL()
 * @method static static A4()
 */
final class PaperSizeEnum extends Enum
{
    const LETTER    =   'Letter';
    const LEGAL     =   'Legal';
    const A4        =   'A4';
}
