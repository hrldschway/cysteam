<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class PaymentTerms extends Enum
{
    const CBS = "Cash before shipment";
    const COD = "Cash on delivery";
    const EOM = "End of month";
    const NET_7 = "Payment seven days after invoice date";
    const NET_10 = "Payment ten days after invoice date";
    const NET_14 = "Payment 14 days after invoice date";
    const NET_15 = "Payment 15 days after invoice date";
    const NET_20 = "Payment 20 days after invoice date";
    const NET_30 = "Payment 30 days after invoice date";
    const NET_60 = "Payment 60 days after invoice date";
    const NET_90 = "Payment 90 days after invoice date";
}
