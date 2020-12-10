<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static GROCERY()
 * @method static static PHARMACY()
 */
final class Category extends Enum
{
    const GROCERY  = 'Grocery';
    const PHARMACY = 'Pharmacy';
}
