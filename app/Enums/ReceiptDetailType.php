<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FOOT_NOTE()
 * @method static static TERMS_AND_CONDITIONS()
 * @method static static SALES_INVOICE_VALIDITY_IN_NUMBER()
 * @method static static SALES_INVOICE_VALIDITY_IN_WORDS()
 */
final class ReceiptDetailType extends Enum
{
    const FOOT_NOTE                            = 'Foot Note';
    const TERMS_AND_CONDITIONS                 = 'Terms and Conditions';
    const SALES_INVOICE_VALIDITY_IN_NUMBER     = 'Sales Invoice Validity in Number';
    const SALES_INVOICE_VALIDITY_IN_WORDS      = 'Sales Invoice Validity in Words';
}
