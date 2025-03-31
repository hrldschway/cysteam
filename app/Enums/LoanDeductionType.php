<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LOAN_PROCESSING()
 * @method static static VAT()
 * @method static static INSURANCE()
 * @method static static NOTARY_FEE()
 * @method static static LAWYERS_FEE()
 * @method static static SAVINGS()
 * @method static static OTHERS()
 */
final class LoanDeductionType extends Enum
{
    const LOAN_PROCESSING =   'Loan Processing';
    const VAT =               'VAT';
    const INSURANCE =         'Insurance';
    const NOTARY_FEE =        'Notary Fee';
    const LAWYERS_FEE =       'Lawyers Fee';
    const SAVINGS_ACCOUNT =           'Savings Account';
    const OTHERS =            'Others';
}
