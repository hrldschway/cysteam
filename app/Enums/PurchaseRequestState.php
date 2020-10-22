<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static APPROVED()
 * @method static static IN_PROGRESS()
 * @method static static REJECTED()
 * @method static static REVIEW()
 */
final class PurchaseRequestState extends Enum
{
    const APPROVED     = "Approved";
    const IN_PROGRESS = "In Progress";
    const REJECTED    = "Rejected";
    const REVIEW      = "Review";
}
