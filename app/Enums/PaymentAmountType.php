<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LENDING_LOAN_VAT()
 * @method static static LENDING_LOAN_INTEREST()
 * @method static static LENDING_LOAN_PRINCIPAL()
 * @method static static PENALTY()
 */
final class PaymentAmountType extends Enum
{
    const LENDING_LOAN_VAT       =  'Lending Loan Vat';
    const LENDING_LOAN_INTEREST  =  'Lending Loan Interest';
    const LENDING_LOAN_PRINCIPAL =  'Lending Loan Principal';
    const PENALTY                =  'Penalty';
}
