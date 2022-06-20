<?php

namespace App\Enums;

use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeeBenefitType;
use App\Models\PayslipDeductionType;
use App\Models\Supplier;
use BenSampo\Enum\Enum;

/**
 * @method static static COMPANY()
 * @method static static CUSTOMER()
 * @method static static PAYSLIP_DEDUCTION_TYPE()
 * @method static static EMPLOYEE()
 * @method static static EMPLOYEE_BENEFIT_TYPE()
 * @method static static SUPPLIER()
 */
final class PayablePartnerType extends Enum
{
    const COMPANY                = CompanyDetail::class;
    const CUSTOMER               = Customer::class;
    const PAYSLIP_DEDUCTION_TYPE = PayslipDeductionType::class;
    const EMPLOYEE               = Employee::class;
    const EMPLOYEE_BENEFIT_TYPE  = EmployeeBenefitType::class;
    const SUPPLIER               = Supplier::class;
}
