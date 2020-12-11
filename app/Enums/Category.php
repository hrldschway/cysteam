<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PHARMACY()
 * @method static static GROCERY()
 */
final class Category extends Enum
{
    const PHARMACY = 'Pharmacy';
    const GROCERY  = 'Grocery';
}
