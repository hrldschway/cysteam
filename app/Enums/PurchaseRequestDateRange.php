<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LAST_WEEK()
 * @method static static LAST_TWO_WEEKS()
 * @method static static LAST_FOUR_WEEKS()
 */
final class PurchaseRequestDateRange extends Enum
{
    const LAST_WEEK       = 'Last Week';
    const LAST_TWO_WEEKS  = 'Last Two Weeks';
    const LAST_FOUR_WEEKS = 'Last Four Weeks';
}
