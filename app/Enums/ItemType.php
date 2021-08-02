<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static GOODS()
 * @method static static RENTAL()
 * @method static static SERVICES()
 */
final class ItemType extends Enum
{
    const GOODS     =   'Goods';
    const RENTAL    =   'Rental';
    const SERVICES  =   'Services';
}
