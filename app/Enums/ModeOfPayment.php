<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH()
 * @method static static ONLINE()
 * @method static static CREDIT()
 * @method static static POST_DATEST_CHEQUE()
 */
final class ModeOfPayment extends Enum
{
    const CASH =                "Cash";
    const ONLINE =              "Online";
    const CREDIT =              "Credit";
    const POST_DATEST_CHEQUE =  "Post-Dated Cheque";
}
