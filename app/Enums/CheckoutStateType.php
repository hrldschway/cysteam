<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DRAFT()
 * @method static static UNDER_REVIEW()
 * @method static static REJECTED()
 * @method static static APPROVED()
 * @method static static COMPLETED()
 */
final class CheckoutStateType extends Enum
{
    const DRAFT               =   'Draft';
    const UNDER_REVIEW        =   'Under Review';
    const REJECTED            =   'Rejected';
    const APPROVED            =   'Approved';
    const COMPLETED           =   'Completed';
}
