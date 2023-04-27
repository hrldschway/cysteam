<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

final class AccountTitleTypeEnum extends Enum
{
    const CASH = 'Cash';
    const CREDITABLE_WITHHOLDING_TAX = 'Creditable withholding tax';
    const SALES = 'Sales';
    const OUTPUT_VAT = 'Output VAT';
    const ACCOUNTS_RECEIVABLE = 'Accounts Receivable';
    const COST_OF_GOOD_SOLD = 'Cost of good sold';
    const INVENTORY = 'Inventory';
    const BAD_ORDER_EXPENSE = 'Bad order expense';
}
