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
 * @method static static MANAGER()
 * @method static static LOAN_SECURITY_DEPOSIT()
 * @method static static MAINTENANCE()
 * @method static static ALERT_MESSAGE()
 * @method static static SUBSCRIPTION()
 */
final class CompanyDetailType extends Enum
{
    const LOGO         = 'Logo';
    const NAME         = 'Name';
    const ABBREVIATION = 'Abbreviation';
    const ADDRESS      = 'Address';
    const PROVINCE     = 'Province';
    const TELEPHONE_NO = 'Telephone No';
    const MOBILE_NO    = 'Mobile No';
    const EMAIL        = 'Email';
    const MANAGER        = 'Manager';
    const LOAN_SECURITY_DEPOSIT  = 'Loan Security Deposit';
    const MAINTENANCE = 'Maintenance';
    const ALERT_MESSAGE = 'Alert Message';
    const SUBSCRIPTION = 'Subscription';

    const PURCHASE_QUOTATION_APPROVED_BY = 'Purchase Quotation Approved By';
    const PURCHASE_QUOTATION_APPROVER_POSITION = 'Purchase Quotation Approver Position';
}
