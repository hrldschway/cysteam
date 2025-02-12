<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static AP()
 * @method static static CBS()
 * @method static static COD()
 * @method static static EOM()
 * @method static static NET_7()
 * @method static static NET_10()
 * @method static static NET_14()
 * @method static static NET_15()
 * @method static static NET_20()
 * @method static static NET_30()
 * @method static static NET_45()
 * @method static static NET_60()
 * @method static static NET_75()
 * @method static static NET_90()
 * @method static static NET_120()
 */
final class PaymentTerms extends Enum
{
    const AP = "Advance Payment";
    const CBS = "Cash before shipment";
    const COD = "Cash on delivery";
    const EOM = "End of month";
    const NET_7 = "Payment seven days after invoice date";
    const NET_10 = "Payment ten days after invoice date";
    const NET_14 = "Payment 14 days after invoice date";
    const NET_15 = "Payment 15 days after invoice date";
    const NET_20 = "Payment 20 days after invoice date";
    const NET_30 = "Payment 30 days after invoice date";
    const NET_45 = "Payment 45 days after invoice date";
    const NET_60 = "Payment 60 days after invoice date";
    const NET_75 = "Payment 75 days after invoice date";
    const NET_90 = "Payment 90 days after invoice date";
    const NET_120 = "Payment 120 days after invoice date";
}
