<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LOGO()
 * @method static static NAME()
 * @method static static ABBREVIATION()
 * @method static static ADDRESS()
 * @method static static TEL_NO()
 * @method static static MOBILE_NO()
 * @method static static EMAIL()
 * @method static static PREPARED_BY()
 * @method static static CHECKED_BY()
 * @method static static REQUESTED_BY()
 * @method static static APPROVED_BY()
 * @method static static FOOT_NOTE()
 * @method static static TERMS_AND_CONDITIONS()
 * @method static static SALES_INVOICE_VALIDITY_IN_NUMBER()
 * @method static static SALES_INVOICE_VALIDITY_IN_WORDS()
 */
final class CompanyDetailType extends Enum
{
    const LOGO                                 = 'Logo';
    const NAME                                 = 'Name';
    const ABBREVIATION                         = 'Abbreviation';
    const ADDRESS                              = 'Address';
    const TELEPHONE_NO                         = 'Telephone No';
    const MOBILE_NO                            = 'Mobile No';
    const EMAIL                                = 'Email';
    const PREPARED_BY                          = 'Prepared By';
    const CHECKED_BY                           = 'Checked By';
    const REQUESTED_BY                         = 'Requested By';
    const APPROVED_BY                          = 'Approved By';
    const FOOT_NOTE                            = 'Foot Note';
    const TERMS_AND_CONDITIONS                 = 'Terms and Conditions';
    const SALES_INVOICE_VALIDITY_IN_NUMBER     = 'Sales Invoice Validity in Number';
    const SALES_INVOICE_VALIDITY_IN_WORDS      = 'Sales Invoice Validity in Words';
}
