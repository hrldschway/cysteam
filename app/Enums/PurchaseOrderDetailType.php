<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PREPARED_BY()
 * @method static static CHECKED_BY()
 * @method static static REQUESTED_BY()
 * @method static static APPROVED_BY()
 */
final class PurchaseOrderDetailType extends Enum
{
    const PREPARED_BY                          = 'Prepared By';
    const CHECKED_BY                           = 'Checked By';
    const REQUESTED_BY                         = 'Requested By';
    const APPROVED_BY                          = 'Approved By';
}
