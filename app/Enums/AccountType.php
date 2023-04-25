<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ASSETS()
 * @method static static EXPENSES()
 */
final class AccountType extends Enum
{
    const ASSETS = 'Assets';
    const LIABILITIES = 'Liabilities';
	const EQUITY = 'Equity';
	const INCOME = 'Income';
	const EXPENSES = 'Expenses';
}
