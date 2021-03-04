<?php

namespace App\Enums;

use App\Models\CartItem;
use App\Models\Inventory;
use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class GeneralInventoryType extends Enum
{
    const DEBIT =  'Debit';
    const CREDIT = 'Credit';
}
