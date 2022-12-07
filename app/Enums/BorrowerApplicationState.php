<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static IN_PROGRESS()
 * @method static static FOR_APPROVAL()
 * @method static static APPROVED()
 * @method static static REJECTED()
 */
final class BorrowerApplicationState extends Enum
{
    const IN_PROGRESS   =   'In-progress';
    const FOR_APPROVAL  =   'For Approval';
    const APPROVED      =   'Approved';
    const REJECTED      =   'Rejected';
}
