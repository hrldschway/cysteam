<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class EndingInventoryState extends Enum
{
    const PENDING    = 'Pending';
    const PROCESSING = 'Processing';
    const COMPLETED  = 'Completed';
}
