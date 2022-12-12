<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DAILY()
 * @method static static WEEKLY()
 * @method static static BIMONTHLY()
 * @method static static MONTHLY()
 */
final class RepaymentFrequencyEnum extends Enum
{
    const DAILY     =   'Daily';
    const WEEKLY  	=   'Weekly';
    const BIMONTHLY =   'Bi-Monthly';
	const MONTHLY   =   'Monthly';
}
