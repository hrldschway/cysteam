<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static IN_PROGRESS()
 * @method static static REVIEW()
 * @method static static GENERATING()
 * @method static static GENERATED()
 * @method static static REJECTED()
 * @method static static APPROVED()
 */
final class PurchaseRequestState extends Enum
{
    const IN_PROGRESS = "In Progress";
    const REVIEW      = "Review";
    const GENERATING  = "Generating";
    const GENERATED   = "Generated PR is Ready";
    const REJECTED    = "Rejected";
    const APPROVED    = "Approved";
}
