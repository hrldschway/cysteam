<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PENDING()
 * @method static static FOR_APPROVAL()
 * @method static static APPROVED()
 * @method static static REJECTED()
 */
final class ClientPaymentStatus extends Enum
{
    const PENDING       =   'Pending';
    const FOR_APPROVAL  =   'For Approval';
    const APPROVED      =   'Approved';
    const REJECTED      =   'Rejected';
}
