<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static GOODS()
 * @method static static SERVICES()
 */
final class TypeOfExpense extends Enum
{
    const GOODS     =   'Goods';
    const SERVICES  =   'Services';
}
