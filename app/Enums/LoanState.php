<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PROCESSING()
 * @method static static OPEN()
 * @method static static FULLY_PAID()
 * @method static static DEFAULT()
 * @method static static NOT_TAKEN_UP()
 * @method static static APPROVED()
 * @method static static REJECTED()
 * @method static static CANCELLED()
 */
final class LoanState extends Enum
{
    const PROCESSING    =   'Processing';
    const OPEN          =   'Open';
    const FULLY_PAID    =   'Fully Paid';
    const DEFAULT       =   'Default';
    const NOT_TAKEN_UP  =   'Not Taken Up';
    const APPROVED      =   'Approved';
    const REJECTED      =   'Rejected';
    const CANCELLED     =   'Cancelled';
}
