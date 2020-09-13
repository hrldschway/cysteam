<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Cash()
 * @method static static PostDatedCheque()
 */
final class PaymentTerm extends Enum
{
    const Cash =   "Cash";
    const PostDatedCheque =   "Post-Dated Cheque";
}
