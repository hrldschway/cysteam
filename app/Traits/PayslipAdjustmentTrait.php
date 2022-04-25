<?php

namespace App\Traits;

use App\Enums\PayslipAdjustmentType;
use App\Models\PayslipAdjustment;

trait PayslipAdjustmentTrait
{
    /**
     * Adjust Payslip.
     *
     * @param PayslipAdjustment $payslipAdjustment
     * @param boolean $isDelete
     * @return void
     */
    public function adjustPayslip(PayslipAdjustment $payslipAdjustment, $isDelete = false)
    {
        $payslip = $payslipAdjustment->payslip;

        $payslipAmount = $payslip->amount;
        $adjustmentAmount = $payslipAdjustment->amount;

        if ($payslipAdjustment->payslip_adjustment_type == PayslipAdjustmentType::DEBIT) {
            $payslip->amount = $isDelete 
                ? $payslipAmount - $adjustmentAmount
                : $payslipAmount + $adjustmentAmount;

                $payslip->gross_pay = $isDelete
                    ? $payslip->gross_pay - $adjustmentAmount
                    : $payslip->gross_pay + $adjustmentAmount;
        } elseif ($payslipAdjustment->payslip_adjustment_type == PayslipAdjustmentType::CREDIT) {
            $payslip->amount = $isDelete 
                ? $payslipAmount + $adjustmentAmount
                : $payslipAmount - $adjustmentAmount;

            $payslip->total_deductions = $isDelete
                ? $payslip->total_deductions - $adjustmentAmount
                : $payslip->total_deductions + $adjustmentAmount;
        }

        $payslip->save();

        $payroll = $payslip->payroll;
        $payroll->update([
            'amount' => $payroll->payslips->sum('amount'),
        ]);
    }
}