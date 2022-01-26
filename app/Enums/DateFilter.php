<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LAST_TWO_WEEKS()
 * @method static static LAST_THREE_WEEKS()
 * @method static static LAST_FOUR_WEEKS()
 * @method static static LAST_MONTH()
 * @method static static LAST_TWO_MONTHS()
 * @method static static LAST_THREE_MONTHS()
 * @method static static MORE_THAN_THREE_MONTHS()
 */
final class DateFilter extends Enum
{
    const LAST_TWO_WEEKS = 'Last Two Weeks';
	const LAST_THREE_WEEKS = 'Last Three Weeks';
	const LAST_FOUR_WEEKS = 'Last Four Weeks';
	const LAST_MONTH = 'Last month';
	const LAST_TWO_MONTHS = 'Last Two Months';
	const LAST_THREE_MONTHS = 'Last Three Months';
	const MORE_THAN_THREE_MONTHS = 'More Than Three Months';
}
