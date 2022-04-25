<?php

namespace App\Traits;

use App\Models\EmployeeAllowance;
use App\Models\Payslip;

trait EmployeeAllowanceTrait
{
    /**
     * Add allowance to payslip.
     *
     * @param Payslip $payslip
     * @param EmployeeAllowance $employeeAllowance
     * @return void
     */
    public function addAllowanceToPayslip(Payslip $payslip, EmployeeAllowance $employeeAllowance)
    {
        $allowance = $employeeAllowance->amount;
        $salary = $payslip->amount;

        $payslip->amount = $salary + $allowance;
        $payslip->gross_pay = $payslip->gross_pay + $allowance;
        $payslip->save();
    }

    /**
     * Deduct allowance to payslip.
     *
     * @param Payslip $payslip
     * @param EmployeeAllowance $employeeAllowance
     * @return void
     */
    public function deductAllowanceFromPayslip(Payslip $payslip, EmployeeAllowance $employeeAllowance)
    {
        $allowance = $employeeAllowance->amount;
        $salary = $payslip->amount;

        $payslip->amount = $salary - $allowance;
        $payslip->gross_pay = $payslip->gross_pay - $allowance;
        $payslip->save();
    }
}