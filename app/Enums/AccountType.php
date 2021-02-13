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
    const EXPENSES = 'Expenses';
}
